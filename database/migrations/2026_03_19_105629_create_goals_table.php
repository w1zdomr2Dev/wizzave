<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('goals', function (Blueprint $table) {
            $table->id();

            // Foreign key — explicit ang table name, professional standard
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            $table->string('title');
            $table->text('description')->nullable();

            // Amounts — decimal para sa exact precision, walang rounding errors
            $table->decimal('target_amount', 12, 2);
            $table->decimal('starting_amount', 12, 2)->default(0);
            $table->decimal('saved_amount', 12, 2)->default(0);

            // Enum para masiguro na valid lagi ang value
            $table->enum('category', [
                'Travel',
                'Gadget',
                'Emergency',
                'Education',
                'Health',
                'Other',
            ]);

            $table->enum('priority', [
                'Low',
                'Medium',
                'High',
            ])->default('Medium');

            $table->date('target_date');

            // Completion tracking
            $table->boolean('is_completed')->default(false);
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('goals');
    }
};