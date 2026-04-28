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
    Schema::create('accounts', function (Blueprint $table) {
        $table->id();
        $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
        $table->string('code', 20);
        $table->string('name');
        $table->enum('type', ['asset', 'liability', 'equity', 'revenue', 'expense']);
        $table->enum('normal_balance', ['debit', 'credit']);
        $table->boolean('is_active')->default(true);
        $table->timestamps();

        $table->unique(['tenant_id', 'code']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
