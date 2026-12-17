<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('kegiatan', function(Blueprint $t){$t->id();$t->string('nama');$t->string('kode_akses')->unique();$t->boolean('is_active')->default(true);$t->timestamps();});
        Schema::create('petugas', function(Blueprint $t){$t->id();$t->string('nama');$t->string('unit')->nullable();$t->boolean('is_active')->default(true);$t->timestamps();});
        Schema::create('kuis', function(Blueprint $t){$t->id();$t->foreignId('kegiatan_id')->constrained('kegiatan')->cascadeOnDelete();$t->string('jenis');$t->unsignedTinyInteger('kkm')->default(75);$t->unsignedInteger('durasi_menit')->default(15);$t->dateTime('deadline');$t->boolean('is_active')->default(true);$t->timestamps();});
        Schema::create('soal', function(Blueprint $t){$t->id();$t->foreignId('kuis_id')->constrained('kuis')->cascadeOnDelete();$t->text('pertanyaan');$t->json('opsi');$t->unsignedTinyInteger('jawaban_benar');$t->text('pembahasan')->nullable();$t->unsignedInteger('urutan')->default(0);$t->timestamps();});
        Schema::create('hasil_asesmen', function(Blueprint $t){$t->id();$t->foreignId('kegiatan_id')->constrained('kegiatan')->cascadeOnDelete();$t->foreignId('kuis_id')->constrained('kuis')->cascadeOnDelete();$t->foreignId('petugas_id')->constrained('petugas')->cascadeOnDelete();$t->string('nama_petugas');$t->unsignedTinyInteger('nilai');$t->unsignedTinyInteger('kkm');$t->json('jawaban')->nullable();$t->unsignedInteger('attempt')->default(1);$t->boolean('submit_otomatis')->default(false);$t->timestamps();});
    }
    public function down(): void {Schema::dropIfExists('hasil_asesmen');Schema::dropIfExists('soal');Schema::dropIfExists('kuis');Schema::dropIfExists('petugas');Schema::dropIfExists('kegiatan');}
};
