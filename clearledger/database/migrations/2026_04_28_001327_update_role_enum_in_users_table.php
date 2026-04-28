<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    \DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'hod', 'committee') NOT NULL DEFAULT 'committee'");
}

public function down(): void
{
    \DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'hod', 'viewer') NOT NULL DEFAULT 'viewer'");
}
};
