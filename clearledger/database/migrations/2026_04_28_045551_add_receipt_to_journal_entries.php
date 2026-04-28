<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('journal_entries', function (Blueprint $table) {
        $table->string('receipt')->nullable();
    });
}

public function down()
{
    Schema::table('journal_entries', function (Blueprint $table) {
        $table->dropColumn('receipt');
    });
}
};
