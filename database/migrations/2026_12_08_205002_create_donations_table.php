<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('donor_name');
            // Nomor telepon donatur dienkripsi (Laravel Encrypted Casting).
            $table->text('donor_phone')->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->decimal('amount', 15, 2);
            $table->string('payment_method');
            $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending');
            $table->string('reference_code')->unique();
            $table->text('message')->nullable();
            $table->timestamps();

            $table->index(['campaign_id', 'payment_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
