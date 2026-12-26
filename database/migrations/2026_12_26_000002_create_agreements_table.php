<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agreements', function (Blueprint $table) {
            $table->id();
            $table->string('document_number', 100)->unique();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('partner_name');
            $table->string('country', 100)->index();
            $table->string('scope', 30)->default('internasional')->index(); // nasional | internasional
            $table->string('document_type', 20)->default('MoU')->index(); // MoU | MoA | IA
            $table->string('focus_area', 120);
            $table->date('signed_date')->nullable();
            $table->date('start_date');
            $table->date('end_date')->index();
            $table->string('status', 30)->default('aktif')->index(); // aktif | akan_berakhir | berakhir
            $table->text('summary');
            $table->string('document_url', 500)->nullable();
            $table->string('image_path', 500)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agreements');
    }
};
