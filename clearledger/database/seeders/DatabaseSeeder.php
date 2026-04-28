<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Account;
use App\Models\Department;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Tenant
        $tenant = Tenant::create([
            'name'      => 'UTHM Robotics Club',
            'slug'      => 'uthm-robotics',
            'plan_type' => 'premium',
        ]);

        // Admin (Treasurer)
        User::create([
            'tenant_id' => $tenant->id,
            'name'      => 'Ahmad Treasurer',
            'email'     => 'admin@uthm.com',
            'password'  => Hash::make('password'),
            'role'      => 'admin',
        ]);

        // HOD
        User::create([
            'tenant_id' => $tenant->id,
            'name'      => 'Siti HOD',
            'email'     => 'hod@uthm.com',
            'password'  => Hash::make('password'),
            'role'      => 'hod',
        ]);

        // Committee (read-only)
        User::create([
            'tenant_id' => $tenant->id,
            'name'      => 'Ali Committee',
            'email'     => 'committee@uthm.com',
            'password'  => Hash::make('password'),
            'role'      => 'committee',
        ]);

        // Chart of Accounts
        $accounts = [
            ['code' => '1001', 'name' => 'Cash',                'type' => 'asset',     'normal_balance' => 'debit'],
            ['code' => '1002', 'name' => 'Bank',                'type' => 'asset',     'normal_balance' => 'debit'],
            ['code' => '1003', 'name' => 'Accounts Receivable', 'type' => 'asset',     'normal_balance' => 'debit'],
            ['code' => '2001', 'name' => 'Accounts Payable',    'type' => 'liability', 'normal_balance' => 'credit'],
            ['code' => '3001', 'name' => 'Club Funds',          'type' => 'equity',    'normal_balance' => 'credit'],
            ['code' => '4001', 'name' => 'Membership Fees',     'type' => 'revenue',   'normal_balance' => 'credit'],
            ['code' => '4002', 'name' => 'Event Revenue',       'type' => 'revenue',   'normal_balance' => 'credit'],
            ['code' => '4003', 'name' => 'Donations',           'type' => 'revenue',   'normal_balance' => 'credit'],
            ['code' => '5001', 'name' => 'Office Supplies',     'type' => 'expense',   'normal_balance' => 'debit'],
            ['code' => '5002', 'name' => 'Event Expenses',      'type' => 'expense',   'normal_balance' => 'debit'],
            ['code' => '5003', 'name' => 'Transportation',      'type' => 'expense',   'normal_balance' => 'debit'],
            ['code' => '5004', 'name' => 'Meals & Refreshments','type' => 'expense',   'normal_balance' => 'debit'],
        ];

        foreach ($accounts as $account) {
            Account::create([
                'tenant_id'      => $tenant->id,
                'code'           => $account['code'],
                'name'           => $account['name'],
                'type'           => $account['type'],
                'normal_balance' => $account['normal_balance'],
            ]);
        }

        // Departments
        $departments = [
            ['name' => 'General',   'code' => 'GEN'],
            ['name' => 'Events',    'code' => 'EVT'],
            ['name' => 'Sports',    'code' => 'SPT'],
            ['name' => 'Technical', 'code' => 'TEC'],
        ];

        foreach ($departments as $dept) {
            Department::create([
                'tenant_id' => $tenant->id,
                'name'      => $dept['name'],
                'code'      => $dept['code'],
            ]);
        }
    }
}