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
        Schema::create('student_enrollments', function (Blueprint $table) {
            $table->id();
            $table->string('student_name');
            $table->string('student_email');
            $table->string('student_phone');
            $table->text('student_address')->nullable();
            $table->foreignId('program_id')->constrained()->onDelete('cascade');
            $table->foreignId('affiliate_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('referral_code_id')->nullable()->constrained()->onDelete('set null');
            $table->decimal('program_price', 10, 2);
            $table->string('referral_source')->nullable()->comment('link, code, direct');
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
            $table->timestamp('enrolled_at')->useCurrent();
            $table->timestamp('confirmed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['affiliate_id', 'status']);
            $table->index(['program_id', 'status']);
            $table->index(['status', 'enrolled_at']);
            $table->index('student_email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_enrollments');
    }
};