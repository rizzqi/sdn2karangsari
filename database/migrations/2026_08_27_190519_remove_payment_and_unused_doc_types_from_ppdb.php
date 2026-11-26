<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('ppdb_waves', 'registration_fee')) {
            Schema::table('ppdb_waves', function (Blueprint $table) {
                $table->dropColumn('registration_fee');
            });
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE ppdb_registrations MODIFY COLUMN status ENUM('draft','submitted','document_review','document_revision','scheduled_test','passed_test','failed_test','accepted','rejected') DEFAULT 'draft'");
        }

        Schema::dropIfExists('ppdb_payments');

        if (Schema::hasTable('ppdb_document_types')) {
            DB::table('ppdb_document_types')->whereIn('name', ['Ijazah / SKL', 'Surat Keterangan Sehat'])->delete();
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('ppdb_waves', 'registration_fee')) {
            Schema::table('ppdb_waves', function (Blueprint $table) {
                $table->decimal('registration_fee', 12, 2)->default(0);
            });
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE ppdb_registrations MODIFY COLUMN status ENUM('draft','submitted','payment_pending','payment_verified','document_review','document_revision','scheduled_test','passed_test','failed_test','accepted','rejected') DEFAULT 'draft'");
        }

        if (!Schema::hasTable('ppdb_payments')) {
            Schema::create('ppdb_payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('registration_id')->constrained('ppdb_registrations')->cascadeOnDelete();
                $table->decimal('amount', 12, 2);
                $table->enum('method', ['transfer_manual', 'virtual_account', 'qris']);
                $table->string('proof_path')->nullable();
                $table->string('gateway_transaction_id')->nullable();
                $table->enum('status', ['pending', 'paid', 'failed', 'expired'])->default('pending');
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('ppdb_document_types')) {
            DB::table('ppdb_document_types')->insert([
                ['name' => 'Ijazah / SKL', 'is_required' => true, 'allowed_formats' => 'pdf,jpg,png', 'max_size_kb' => 2048, 'sort_order' => 3],
                ['name' => 'Surat Keterangan Sehat', 'is_required' => false, 'allowed_formats' => 'pdf,jpg,png', 'max_size_kb' => 2048, 'sort_order' => 7],
            ]);
        }
    }
};

