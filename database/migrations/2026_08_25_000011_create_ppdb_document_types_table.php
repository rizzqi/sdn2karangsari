<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppdb_document_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->boolean('is_required')->default(true);
            $table->string('allowed_formats')->default('pdf,jpg,png');
            $table->integer('max_size_kb')->default(2048);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppdb_document_types');
    }
};
