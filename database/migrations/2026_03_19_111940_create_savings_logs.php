<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savings_logs', function (Blueprint $table) {
            $table->id();

            // Each log belongs to a specific goal and user.
            // Deleting a goal or user will cascade and remove all related logs.
            $table->foreignId('goal_id')->constrained('goals')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            // The amount added in this savings entry.
            // Decimal for exact precision — no rounding errors on financial data.
            $table->decimal('amount', 12, 2);

            // The date of the savings entry.
            // Not necessarily today — users may log past savings.
            $table->date('date');

            // Optional note describing the source of the savings.
            // e.g. "Bonus from work", "Sold old laptop"
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savings_logs');
    }
};