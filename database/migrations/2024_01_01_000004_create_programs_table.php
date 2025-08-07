<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['online', 'offline', 'group', 'branch']);
            $table->string('category')->nullable()->comment('Kids, Teen, TOEFL, etc.');
            $table->string('location')->nullable()->comment('For offline/branch programs');
            $table->string('duration')->nullable()->comment('2 weeks, 1 month, etc.');
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('commission_rate', 5, 2)->nullable()->comment('Program-specific commission rate');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['type', 'is_active']);
            $table->index(['category', 'is_active']);
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};