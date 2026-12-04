<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nickname', 80);
            $table->string('address', 255);
            $table->string('city', 120);
            $table->string('state', 2);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'nickname']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
