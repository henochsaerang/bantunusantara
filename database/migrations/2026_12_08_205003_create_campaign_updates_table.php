<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaign_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('post_location');
            $table->string('title');
            $table->text('content');
            $table->string('source_verification');
            $table->boolean('is_sensitive')->default(true);
            $table->timestamp('incident_time');
            $table->softDeletes();
            $table->timestamps();

            $table->index(['campaign_id', 'incident_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_updates');
    }
};
