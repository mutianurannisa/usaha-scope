<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('org_surveys', function (Blueprint $t) {
            $t->id();
            $t->foreignId('business_id')->constrained()->cascadeOnDelete();
            $t->json('jawaban');
            $t->json('skor_faktor');
            $t->decimal('total_skor', 4, 1);
            $t->unsignedTinyInteger('skor100');
            $t->string('status', 20);
            $t->string('label', 40);
            $t->text('rekomendasi');
            $t->string('sumber', 10)->default('lokal'); // n8n | lokal
            $t->string('catatan', 255)->nullable();
            $t->timestamps();
            $t->index(['business_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('org_surveys');
    }
};
