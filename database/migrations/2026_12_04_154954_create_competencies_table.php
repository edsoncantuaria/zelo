<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competencies', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('contract_id')->constrained()->cascadeOnDelete();
            $table->date('reference_month');
            $table->date('due_on');
            $table->unsignedInteger('amount_cents');
            $table->date('received_at')->nullable();
            $table->string('payment_method', 30)->nullable();
            $table->timestamps();

            $table->unique(['contract_id', 'reference_month']);
            $table->index(['due_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competencies');
    }
};
