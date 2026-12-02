<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DamageReport extends Model
{
    protected $fillable = [
        'loan_id',
        'facility_name',
        'quantity',
        'damage_type',
        'description',
        'status',
        'reported_by',
        'resolved_by',
        'resolved_at',
        'resolution_note',
    ];

    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
        ];
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    /**
     * Terapkan dampak laporan ke stok fasilitas (khusus barang).
     * - rusak : stok rusak bertambah
     * - hilang: stok total berkurang
     */
    public function applyStockImpact(): void
    {
        if (!in_array($this->damage_type, ['rusak', 'hilang'], true)) {
            return;
        }

        $facility = Facility::query()
            ->where('name', $this->facility_name)
            ->where('type', 'barang')
            ->first();

        if (!$facility) {
            return;
        }

        $quantity = (int) $this->quantity;

        if ($this->damage_type === 'rusak') {
            $facility->stock_damaged = min(
                (int) $facility->stock_total,
                (int) $facility->stock_damaged + $quantity
            );
        } else {
            $facility->stock_total = max(
                (int) $facility->stock_damaged,
                (int) $facility->stock_total - $quantity
            );
        }

        $facility->save();
    }
}
