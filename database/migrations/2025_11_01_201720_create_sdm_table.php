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
        Schema::create('sdm', function (Blueprint $table) {
            $table->uuid('sdm_id')->primary()->comment('ID unik setiap SDM (Primary Key)');
            $table->string('nama_sdm', 100)->comment('Nama lengkap pegawai atau personil');
            $table->string('nip', 30)->nullable()->comment('Nomor Induk Pegawai (jika ASN). Bisa kosong untuk non-ASN');
            $table->string('jabatan', 100)->comment('Jabatan fungsional atau struktural');
            $table->string('unit_kerja', 100)->comment('Sub-unit atau seksi tempat SDM bekerja');
            $table->foreignId('dinas_id')->constrained('dinas')->comment('Menghubungkan SDM dengan dinas/instansi');
            $table->enum('status_kepegawaian', ['ASN', 'Non-ASN', 'Kontrak', 'Magang'])->comment('Status administratif SDM');
            $table->string('tingkat_pendidikan', 50)->comment('Pendidikan terakhir (mis. S1 Informatika)');
            $table->text('kompetensi')->nullable()->comment('Kompetensi utama SDM, misalnya "Administrasi Server, Keamanan Data"');
            $table->text('sertifikasi')->nullable()->comment('Sertifikasi profesional, misalnya "CompTIA Security+, CCNA"');
            $table->integer('pengalaman_kerja')->comment('Lama pengalaman kerja (tahun)');
            $table->string('peran_sistem', 50)->comment('Peran SDM di aplikasi (mis. User Dinas, Verifikator, Admin Kota)');
            $table->enum('tingkat_risiko_sdm', ['Low', 'Medium', 'High'])->comment('Risiko individu berdasarkan sensitivitas peran (misalnya admin server = High)');
            $table->enum('status_sdm', ['Aktif', 'Tidak Aktif', 'Mutasi', 'Pensiun'])->comment('Status keberlangsungan pegawai');
            $table->dateTime('tanggal_bergabung')->comment('Tanggal pegawai bergabung');
            $table->string('asset_parent_id', 20)->nullable()->comment('Jika SDM bertanggung jawab terhadap aset tertentu (misal laptop, VM, server)');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            // Add indexes for better performance
            $table->index('nip');
            $table->index('nama_sdm');
            $table->index('dinas_id');
            $table->index('status_sdm');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sdm');
    }
};
