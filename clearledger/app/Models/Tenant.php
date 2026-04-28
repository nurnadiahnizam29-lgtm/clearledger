<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'plan_type',
        'trial_ends_at'
    ];

    public function accounts()
    {
        return $this->hasMany(Account::class);
    }

    public function departments()
    {
        return $this->hasMany(Department::class);
    }

    public function journalEntries()
    {
        return $this->hasMany(JournalEntry::class);
    }
}