<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->date('queue_date');
            $table->unsignedInteger('number');
            $table->string('name');
            $table->unsignedTinyInteger('party_size');
            $table->string('phone', 20)->nullable();
            $table->string('status', 20)->default('menunggu');
            $table->string('token', 32)->unique();
            $table->timestamp('called_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();

            $table->unique(['category_id', 'queue_date', 'number']);
            $table->index(['queue_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
