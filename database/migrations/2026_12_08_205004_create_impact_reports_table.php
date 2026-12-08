<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('impact_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reported_by')->constrained('users')->restrictOnDelete();
            $table->string('post_name');
            // Sumber otoritatif wajib diisi (UU ITE — anti-hoaks).
            $table->string('reference_source');
            // Data minimization: TIDAK ADA nama korban, NIK, atau alamat rumah.
            $table->integer('fatalities_count')->default(0);
            $table->integer('injured_count')->default(0);
            $table->integer('displaced_count')->default(0);
            $table->text('urgent_needs');
            $table->enum('verification_status', ['unverified', 'verified', 'rejected'])
                ->default('unverified');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            $table->index(['campaign_id', 'verification_status']);
            $table->index('post_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('impact_reports');
    }
};
