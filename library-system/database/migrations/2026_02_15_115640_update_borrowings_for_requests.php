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
        Schema::table('borrowings', function (Blueprint $table) {
            $table->foreignId('librarian_id')->nullable()->change();
            $table->date('borrow_date')->nullable()->change();
            $table->date('due_date')->nullable()->change();
            $table->string('status')->default('pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->foreignId('librarian_id')->nullable(false)->change();
            $table->date('borrow_date')->nullable(false)->change();
            $table->date('due_date')->nullable(false)->change();
            $table->enum('status', ['borrowed', 'returned', 'overdue'])->default('borrowed')->change();
        });
    }
};
