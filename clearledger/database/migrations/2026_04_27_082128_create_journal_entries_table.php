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
    Schema::create('journal_entries', function (Blueprint $table) {
        $table->id();
        $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
        $table->string('reference_number')->nullable();
        $table->date('transaction_date');
        $table->string('description');
        $table->enum('source_type', [
            'expense',
            'income',
            'invoice',
            'payment',
            'transfer',
            'manual'
        ]);
        $table->unsignedBigInteger('source_id')->nullable();
        $table->enum('status', [
            'draft',
            'pending_approval',
            'approved',
            'rejected',
            'posted'
        ])->default('draft');
        $table->foreignId('created_by')->constrained('users');
        $table->foreignId('approved_by')->nullable()->constrained('users');
        $table->timestamp('approved_at')->nullable();
        $table->text('remarks')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journal_entries');
    }
};
