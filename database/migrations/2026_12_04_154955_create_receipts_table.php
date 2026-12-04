<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receipts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('competency_id')->constrained()->cascadeOnDelete();
            $table->string('number', 20);
            $table->unsignedInteger('number_int');
            $table->string('landlord_name', 120);
            $table->string('landlord_cpf', 14)->nullable();
            $table->string('landlord_city', 120)->nullable();
            $table->string('tenant_name', 120);
            $table->string('tenant_document', 18)->nullable();
            $table->string('property_nickname', 80);
            $table->string('property_address', 255);
            $table->string('property_city_state', 140);
            $table->date('reference_month');
            $table->string('period_label', 60);
            $table->unsignedInteger('amount_cents');
            $table->text('amount_words');
            $table->date('received_on');
            $table->string('payment_method', 30);
            $table->date('issued_on');
            $table->string('issued_place', 140)->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancel_reason')->nullable();
            $table->unsignedInteger('reprint_count')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'number_int']);
            $table->index(['user_id', 'issued_on']);
            $table->index(['competency_id', 'cancelled_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};
