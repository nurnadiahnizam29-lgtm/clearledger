<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $fillable = [
        'tenant_id',
        'code',
        'name',
        'type',
        'normal_balance',
        'is_active'
        
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function journalItems()
    {
        return $this->hasMany(JournalItem::class);
    }
}