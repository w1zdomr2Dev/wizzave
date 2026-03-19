<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();

            // Each log belongs to a user.
            // Deleting a user will cascade and remove all related activity logs.
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            // A short description of what the user did.
            // e.g. "Created goal: Japan Trip", "Added ₱10,000 to Japan Trip"
            // String instead of text — actions are always short and concise.
            $table->string('action');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};