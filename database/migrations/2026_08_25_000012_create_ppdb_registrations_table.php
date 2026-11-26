<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppdb_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number')->unique();
            $table->foreignId('ppdb_wave_id')->constrained('ppdb_waves')->cascadeOnDelete();
            $table->string('full_name');
            $table->string('nik')->unique();
            $table->string('nisn')->nullable();
            $table->string('birth_place')->nullable();
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['Laki-laki', 'Perempuan']);
            $table->string('religion')->nullable();
            $table->text('address');
            $table->string('phone')->nullable();
            $table->string('email');
            $table->string('password');
            $table->string('child_order')->nullable();
            $table->string('father_name')->nullable();
            $table->string('father_job')->nullable();
            $table->string('father_education')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('mother_job')->nullable();
            $table->string('mother_education')->nullable();
            $table->string('parent_income')->nullable();
            $table->string('previous_school')->nullable();
            $table->string('previous_school_npsn')->nullable();
            $table->integer('graduation_year')->nullable();
            $table->string('photo_path')->nullable();
            $table->enum('status', [
                'draft', 'submitted',
                'document_review', 'document_revision', 'scheduled_test',
                'passed_test', 'failed_test', 'accepted', 'rejected'
            ])->default('draft');
            $table->text('admin_note')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppdb_registrations');
    }
};
