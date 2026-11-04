<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('businesses', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('nama', 120);
            $t->string('jenis_usaha', 30)->default('lainnya');
            $t->string('kota', 80)->nullable();
            $t->date('tanggal_mulai')->nullable();
            $t->timestamps();
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('business_id')->constrained()->cascadeOnDelete();
            $t->string('nama', 120);
            $t->string('kategori', 60)->nullable();
            $t->unsignedBigInteger('harga_jual');
            $t->unsignedBigInteger('hpp')->default(0);
            $t->boolean('aktif')->default(true);
            $t->timestamps();
        });

        Schema::create('transactions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('business_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->date('tanggal');
            $t->string('nama_item', 120);
            $t->unsignedInteger('qty');
            $t->unsignedBigInteger('harga_satuan');
            $t->unsignedBigInteger('hpp_satuan')->default(0);
            $t->unsignedBigInteger('total');
            $t->unsignedBigInteger('hpp_total')->default(0);
            $t->string('metode_bayar', 20)->default('tunai');
            $t->string('catatan', 255)->nullable();
            $t->timestamps();
            $t->index(['business_id', 'tanggal']);
        });

        Schema::create('expenses', function (Blueprint $t) {
            $t->id();
            $t->foreignId('business_id')->constrained()->cascadeOnDelete();
            $t->date('tanggal');
            $t->string('kategori', 30);
            $t->unsignedBigInteger('jumlah');
            $t->string('catatan', 255)->nullable();
            $t->timestamps();
            $t->index(['business_id', 'tanggal']);
        });

        Schema::create('health_scores', function (Blueprint $t) {
            $t->id();
            $t->foreignId('business_id')->constrained()->cascadeOnDelete();
            $t->date('periode');
            $t->unsignedTinyInteger('skor_total');
            $t->json('skor_dimensi');
            $t->unsignedTinyInteger('kelengkapan_data')->default(0);
            $t->timestamps();
            $t->unique(['business_id', 'periode']);
        });

        Schema::create('org_assessments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('business_id')->unique()->constrained()->cascadeOnDelete();
            $t->json('jawaban');
            $t->unsignedTinyInteger('skor');
            $t->timestamps();
        });

        Schema::create('recommendations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('business_id')->constrained()->cascadeOnDelete();
            $t->string('kode_aturan', 10);
            $t->string('judul', 160);
            $t->text('penyebab');
            $t->text('langkah');
            $t->string('prioritas', 10)->default('sedang'); // tinggi | sedang | rendah
            $t->string('status', 12)->default('baru');      // baru | dikerjakan | selesai | abaikan
            $t->timestamps();
            $t->index(['business_id', 'status']);
        });
    }

    public function down(): void
    {
        foreach (['recommendations', 'org_assessments', 'health_scores', 'expenses', 'transactions', 'products', 'businesses'] as $tbl) {
            Schema::dropIfExists($tbl);
        }
    }
};
