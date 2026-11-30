<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Loan;
use App\Models\ApprovalHistory;
use App\Models\LoanRevision;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoanController extends Controller
{
    private const BLOCKING_STATUSES = ['pending_admin', 'pending', 'approved'];

    public function create(): View
    {
        abort_unless(Auth::check() && Auth::user()->role === 'mahasiswa', 403);
        $facilities = Facility::where('status', 'aktif')->where('condition', 'baik')->orderBy('name')->get();
        return view('user.loan-create', compact('facilities'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(Auth::check() && Auth::user()->role === 'mahasiswa', 403);
        $data = $this->validateLoan($request);
        $facilities = Facility::whereIn('id', array_keys($data['facilities']))->get()->keyBy('id');
        abort_if($facilities->count() !== count($data['facilities']), 422, 'Ada fasilitas yang tidak valid.');

        foreach ($facilities as $facility) {
            $qty = (int) $data['facilities'][$facility->id];
            if ($facility->type === 'ruangan' && $qty !== 1) throw ValidationException::withMessages(["facilities.{$facility->id}" => 'Jumlah fasilitas ruangan harus 1.']);
            if ($qty < 1) throw ValidationException::withMessages(["facilities.{$facility->id}" => 'Jumlah harus lebih dari nol.']);
            if ($facility->type === 'ruangan' && $facility->capacity && $data['participant_count'] > $facility->capacity) {
                throw ValidationException::withMessages(['participant_count' => "Jumlah peserta melebihi kapasitas {$facility->name} ({$facility->capacity} orang)."]);
            }
            if ($facility->type === 'barang') $this->ensureStockAvailable($facility, $qty, $data['start_at'], $data['end_at']);
            else $this->ensureScheduleAvailable($facility, $data['start_at'], $data['end_at']);
        }

        $loan = DB::transaction(function () use ($request, $data, $facilities) {
            $loan = Loan::create([
                'code' => 'PJ-' . now()->format('ymd') . '-' . Str::upper(Str::random(5)),
                'user_id' => Auth::id(), 'activity_name' => $data['activity_name'],
                'organization' => $data['organization'] ?? null, 'description' => $data['description'],
                'responsible_name' => $data['responsible_name'], 'responsible_contact' => $data['responsible_contact'],
                'participant_count' => $data['participant_count'], 'start_at' => $data['start_at'], 'end_at' => $data['end_at'],
                'facility_name' => $facilities->pluck('name')->implode(', '),
                'quantity' => collect($data['facilities'])->sum(), 'additional_notes' => $data['additional_notes'] ?? null,
                'status' => 'pending_admin',
            ]);
            foreach ($facilities as $facility) $loan->facilities()->attach($facility->id, ['quantity' => (int) $data['facilities'][$facility->id]]);
            $this->saveUpload($request->file('ktm'), $loan, 'ktm');
            if ($request->hasFile('document')) $this->saveUpload($request->file('document'), $loan, 'pendukung');
            return $loan;
        });

        return redirect()->route('user.loans')->with('success', 'Pengajuan berhasil dikirim dengan status Menunggu Admin. Kode: ' . $loan->code);
    }

    private function validateLoan(Request $request): array
    {
        return $request->validate([
            'activity_name' => ['required','string','max:150'],
            'organization' => ['nullable','string','max:150','regex:/^[\pL\pM\s.&()\-\']+$/u'],
            'description' => ['required','string','max:5000'],
            'responsible_name' => ['required','string','max:150','regex:/^[\pL\pM\s.\'-]+$/u'],
            'responsible_contact' => ['required','regex:/^[0-9+()\-\s]{8,20}$/'],
            'participant_count' => ['required','integer','min:1','max:100000'],
            'start_at' => ['required','date','after_or_equal:now'],
            'end_at' => ['required','date','after:start_at'],
            'facilities' => ['required','array','min:1'],
            'facilities.*' => ['required','integer','min:1','max:10000'],
            'ktm' => ['required','file','mimes:jpg,jpeg,png,pdf','max:5120'],
            'document' => ['nullable','file','mimes:pdf,doc,docx','max:5120'],
            'additional_notes' => ['nullable','string','max:2000'],
        ], [
            'organization.regex' => 'Nama organisasi tidak boleh mengandung angka atau simbol yang tidak sesuai.',
            'responsible_name.regex' => 'Nama penanggung jawab hanya boleh berisi huruf dan tanda baca nama.',
            'responsible_contact.regex' => 'Nomor kontak hanya boleh berisi angka dan karakter nomor telepon.',
            'end_at.after' => 'Waktu selesai harus lebih besar daripada waktu mulai.',
            'ktm.required' => 'Kartu Tanda Mahasiswa wajib diunggah.',
            'ktm.mimes' => 'KTM harus berupa JPG, JPEG, PNG, atau PDF.',
            'ktm.max' => 'Ukuran KTM maksimal 5 MB.',
        ]);
    }

    private function ensureScheduleAvailable(Facility $facility, string $start, string $end, ?int $excludeLoanId = null): void
    {
        $busy = DB::table('loan_facilities')->join('loans','loans.id','=','loan_facilities.loan_id')
            ->where('loan_facilities.facility_id',$facility->id)->whereIn('loans.status',self::BLOCKING_STATUSES)
            ->where('loans.start_at','<',$end)->where('loans.end_at','>',$start)->when($excludeLoanId,fn($q)=>$q->where('loans.id','!=',$excludeLoanId))->exists();
        if ($busy) throw ValidationException::withMessages(['start_at' => "{$facility->name} sudah terisi atau menunggu verifikasi pada rentang waktu tersebut."]);
    }

    private function ensureStockAvailable(Facility $facility, int $requested, string $start, string $end, ?int $excludeLoanId = null): void
    {
        $reserved = DB::table('loan_facilities')->join('loans','loans.id','=','loan_facilities.loan_id')
            ->where('loan_facilities.facility_id',$facility->id)->whereIn('loans.status',self::BLOCKING_STATUSES)
            ->where('loans.start_at','<',$end)->where('loans.end_at','>',$start)->when($excludeLoanId,fn($q)=>$q->where('loans.id','!=',$excludeLoanId))->sum('loan_facilities.quantity');
        $available = max(0, (int)$facility->stock_total - (int)$facility->stock_damaged - (int)$reserved);
        if ($requested > $available) throw ValidationException::withMessages(["facilities.{$facility->id}" => "Stok {$facility->name} tersedia {$available} unit."]);
    }

    private function saveUpload($file, Loan $loan, string $type): void
    {
        $path = $file->store('loan-documents', 'local');
        $loan->documents()->create(['document_type'=>$type,'original_name'=>$file->getClientOriginalName(),'file_path'=>$path,'mime_type'=>$file->getMimeType(),'file_size'=>$file->getSize()]);
    }

    public function index(): View
    {
        $loans = Loan::with(['documents','facilities'])->where('user_id',Auth::id())->latest()->paginate(10)->withQueryString();
        return view('user.loans', compact('loans'));
    }

    public function show(Loan $loan): View
    {
        $this->authorizeOwner($loan); $loan->load(['documents','facilities']);
        return view('user.loan-detail', compact('loan'));
    }

    public function edit(Loan $loan): View
    {
        $this->authorizeOwner($loan);
        return view('user.loan-edit', ['loan'=>$loan->load(['documents','facilities']), 'facilities'=>Facility::where('status','aktif')->where('condition','baik')->orderBy('name')->get()]);
    }

    public function update(Request $request, Loan $loan): RedirectResponse
    {
        $this->authorizeOwner($loan);
        $data = $request->validate([
            'activity_name'=>['required','string','max:150'],
            'organization'=>['nullable','string','max:150','regex:/^[\pL\pM\s.&()\-\']+$/u'],
            'description'=>['required','string','max:5000'],
            'responsible_name'=>['required','string','max:150','regex:/^[\pL\pM\s.\'-]+$/u'],
            'responsible_contact'=>['required','regex:/^[0-9+()\-\s]{8,20}$/'],
            'participant_count'=>['required','integer','min:1','max:100000'],
            'start_at'=>['required','date','after_or_equal:now'],
            'end_at'=>['required','date','after:start_at'],
            'facilities'=>['required','array','min:1'], 'facilities.*'=>['required','integer','min:1','max:10000'],
            'ktm'=>['nullable','file','mimes:jpg,jpeg,png,pdf','max:5120'],
            'document'=>['nullable','file','mimes:pdf,doc,docx','max:5120'],
            'additional_notes'=>['nullable','string','max:2000'],
        ]);
        $selected = Facility::whereIn('id',array_keys($data['facilities']))->get()->keyBy('id');
        abort_if($selected->count() !== count($data['facilities']),422,'Ada fasilitas yang tidak valid.');
        foreach ($selected as $facility) {
            $qty=(int)$data['facilities'][$facility->id];
            if ($qty < 1) throw ValidationException::withMessages(["facilities.{$facility->id}"=>'Jumlah harus lebih dari nol.']);
            if ($facility->type === 'ruangan' && $facility->capacity && $data['participant_count'] > $facility->capacity) throw ValidationException::withMessages(['participant_count'=>"Jumlah peserta melebihi kapasitas {$facility->name} ({$facility->capacity} orang)."]);
            if ($facility->type === 'barang') $this->ensureStockAvailable($facility,$qty,$data['start_at'],$data['end_at'],$loan->id);
            else $this->ensureScheduleAvailable($facility,$data['start_at'],$data['end_at'],$loan->id);
        }
        DB::transaction(function () use ($request,$data,$loan,$selected) {
            $loan->update(['activity_name'=>$data['activity_name'],'organization'=>$data['organization']??null,'description'=>$data['description'],'responsible_name'=>$data['responsible_name'],'responsible_contact'=>$data['responsible_contact'],'participant_count'=>$data['participant_count'],'start_at'=>$data['start_at'],'end_at'=>$data['end_at'],'facility_name'=>$selected->pluck('name')->implode(', '),'quantity'=>collect($data['facilities'])->sum(),'additional_notes'=>$data['additional_notes']??null]);
            $sync=[]; foreach($selected as $facility) $sync[$facility->id]=['quantity'=>(int)$data['facilities'][$facility->id]];
            $loan->facilities()->sync($sync);
            if($request->hasFile('ktm')) { $loan->documents()->where('document_type','ktm')->delete(); $this->saveUpload($request->file('ktm'),$loan,'ktm'); }
            if($request->hasFile('document')) { $loan->documents()->where('document_type','pendukung')->delete(); $this->saveUpload($request->file('document'),$loan,'pendukung'); }
        });
        return redirect()->route('user.loan.detail',$loan)->with('success','Pengajuan berhasil diperbarui.');
    }

    public function destroy(Loan $loan): RedirectResponse
    {
        $this->authorizeOwner($loan);
        $loan->delete();
        return redirect()->route('user.loans')->with('success','Pengajuan dibatalkan.');
    }

    private function authorizeOwner(Loan $loan): void { abort_unless(Auth::check() && (int)$loan->user_id === (int)Auth::id() && Auth::user()->role === 'mahasiswa',403); }

    public function calendar(): View { return view('user.calendar', ['facilities'=>Facility::where('status','aktif')->orderBy('name')->get()]); }

    public function calendarEvents(Request $request): JsonResponse
    {
        $facilityId = $request->integer('facility_id');
        if (!$facilityId) return response()->json([]);
        $loans = Loan::whereIn('status',self::BLOCKING_STATUSES)->whereHas('facilities',fn($q)=>$q->where('facilities.id',$facilityId))->get();
        $events = $loans->map(function($loan) {
            $approved = $loan->status === 'approved';
            return ['id'=>$loan->id,'title'=>($approved?'Terisi':'Menunggu verifikasi').' · '.$loan->start_at->format('H:i').'–'.$loan->end_at->format('H:i'),
                'start'=>$loan->start_at->toIso8601String(),'end'=>$loan->end_at->toIso8601String(),
                'backgroundColor'=>$approved?'#dc3545':'#eab308','borderColor'=>$approved?'#dc3545':'#eab308','textColor'=>$approved?'#fff':'#212529','display'=>'block'];
        });
        return response()->json($events);
    }

    public function adminIndex(Request $request): View
    {
        $query=Loan::with(['documents','user','facilities'])->latest();
        if($request->filled('keyword')) { $k=$request->string('keyword')->toString(); $query->where(fn($q)=>$q->where('code','like',"%$k%")->orWhere('responsible_name','like',"%$k%")->orWhere('activity_name','like',"%$k%")); }
        if($request->filled('status')) $query->where('status',$request->string('status')->toString());
        if($request->filled('date')) $query->whereDate('start_at',$request->string('date')->toString());
        $loans=$query->paginate(10)->withQueryString(); return view('admin.loans',compact('loans')+['role'=>'admin']);
    }

    public function verificationIndex(): View
    {
        $loans = Loan::with(['documents', 'user', 'facilities'])
            ->whereIn('status', ['pending_admin', 'pending'])
            ->latest()
            ->paginate(10);

        return view('admin.verification', compact('loans') + [
            'role' => 'admin'
        ]);
    }


    public function processDecision(Request $request, Loan $loan): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', 'in:approved,rejected,revision'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        if (
            in_array($data['decision'], ['rejected', 'revision'])
            && empty(trim($data['notes'] ?? ''))
        ) {
            throw ValidationException::withMessages([
                'notes' => 'Catatan wajib diisi untuk menolak atau meminta revisi.',
            ]);
        }

        DB::transaction(function () use ($loan, $data) {
            $lockedLoan = Loan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                in_array($lockedLoan->status, ['pending_admin', 'pending']),
                422,
                'Pengajuan ini sudah diproses.'
            );

            $decision = $data['decision'];
            $notes = $data['notes'] ?? null;

            ApprovalHistory::create([
                'loan_id' => $lockedLoan->id,
                'admin_id' => Auth::id(),
                'action' => $decision,
                'notes' => $notes,
            ]);

            if ($decision === 'approved') {
                $lockedLoan->update([
                    'status' => 'approved',
                    'rejection_note' => null,
                ]);
            } elseif ($decision === 'rejected') {
                $lockedLoan->update([
                    'status' => 'rejected',
                    'rejection_note' => $notes,
                ]);
            } else {
                LoanRevision::create([
                    'loan_id' => $lockedLoan->id,
                    'user_id' => $lockedLoan->user_id,
                    'request_note' => $notes,
                    'status' => 'pending_admin',
                ]);

                $lockedLoan->update([
                    'status' => 'revision_requested',
                ]);
            }
        });

        return redirect()
            ->route('admin.loan.detail', $loan->id)
            ->with('success', 'Keputusan verifikasi berhasil disimpan.');
    }


    public function adminShow(Loan $loan): View
    {
        $loan->load([
            'documents',
            'user',
            'facilities',
            'approvalHistories.admin',
        ]);

        return view('admin.loan-detail', compact('loan') + ['role' => 'admin']);
    }

    public function downloadDocument(Loan $loan, int $document) { $this->authorizeOwner($loan); return $this->sendDocument($loan,$document); }
    public function adminDownloadDocument(Loan $loan, int $document) { return $this->sendDocument($loan,$document); }
    private function sendDocument(Loan $loan,int $document) { $d=$loan->documents()->findOrFail($document); $path=Storage::disk('local')->path($d->file_path); abort_unless(file_exists($path),404); return response()->download($path,$d->original_name); }
}
