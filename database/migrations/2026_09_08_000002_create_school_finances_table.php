<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_finances', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('fiscal_year', 10);
            $table->string('period')->nullable();
            $table->string('category')->default('BOS Reguler');
            $table->decimal('total_budget', 15, 2)->nullable();
            $table->decimal('total_spent', 15, 2)->nullable();
            $table->text('description')->nullable();
            $table->longText('content')->nullable();
            $table->string('file_url')->nullable();
            $table->boolean('is_published')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_finances');
    }
};
