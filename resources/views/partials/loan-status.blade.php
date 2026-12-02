{{-- Badge status pengajuan. Parameter: $status (wajib), $label (opsional). --}}
<span class="status {{ $status }}">{{ $label ?? (\App\Models\Loan::STATUS_LABELS[$status] ?? ucfirst($status)) }}</span>
