<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalEntry extends Model
{
    protected $fillable = [
        'tenant_id',
        'reference_number',
        'transaction_date',
        'description',
        'source_type',
        'source_id',
        'status',
        'created_by',
        'approved_by',
        'approved_at',
        'remarks',

        // ⭐ TAMBAH NI
        'receipt'
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'approved_at'      => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function items()
    {
        return $this->hasMany(JournalItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function isBalanced(): bool
    {
        $totalDebit  = $this->items->sum('debit');
        $totalCredit = $this->items->sum('credit');

        return round($totalDebit, 4) === round($totalCredit, 4);
    }
}