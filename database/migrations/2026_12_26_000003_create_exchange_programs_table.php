<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exchange_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agreement_id')->nullable()->constrained('agreements')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('partner_university');
            $table->string('country', 100)->index();
            $table->string('direction', 20)->default('outbound')->index(); // inbound | outbound
            $table->string('program_type', 40)->default('student_exchange')->index(); // student_exchange | faculty_exchange | short_course | joint_degree
            $table->string('semester_period', 100);
            $table->unsignedInteger('quota')->default(1);
            $table->date('deadline_date')->nullable()->index();
            $table->string('status', 20)->default('dibuka')->index(); // dibuka | segera | ditutup
            $table->string('excerpt', 400);
            $table->text('description');
            $table->text('requirements')->nullable();
            $table->string('registration_url', 500)->nullable();
            $table->string('image_path', 500)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exchange_programs');
    }
};
