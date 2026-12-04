<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('tenant_name', 120);
            $table->string('tenant_document', 18)->nullable();
            $table->unsignedInteger('monthly_rent_cents');
            $table->unsignedTinyInteger('due_day');
            $table->date('starts_on');
            $table->date('ends_on')->nullable();
            $table->string('adjustment_note', 255)->default('Reajuste anual; o usuário informa o novo valor.');
            $table->timestamps();

            $table->index(['property_id', 'ends_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
