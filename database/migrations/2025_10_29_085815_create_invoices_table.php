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
        Schema::create('invoices', function (Blueprint $table) {
        $table->id();
        $table->foreignId('lead_id')->constrained()->onDelete('cascade');
        $table->decimal('amount', 10, 2);
        $table->decimal('paid_amount', 10, 2)->default(0);
        $table->decimal('balance', 10, 2)->default(0);
        $table->date('due_date')->nullable();
        $table->string('status')->default('pending'); // pending, paid, overdue
        $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
