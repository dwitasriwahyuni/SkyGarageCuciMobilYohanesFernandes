
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wash_queues', function (Blueprint $table) {
            $table->id();

            $table->string('kode_antrean')->unique();

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            $table->foreignId('package_id')
                ->constrained('packages')
                ->restrictOnDelete();

            $table->string('plat_nomor', 20);

            $table->date('tanggal_antrean');

            $table->time('waktu_diminta')->nullable();

            $table->enum('status', [
                'menunggu_konfirmasi',
                'dikonfirmasi',
                'menunggu',
                'diproses',
                'selesai',
                'dibatalkan'
            ])->default('menunggu_konfirmasi');

            $table->timestamp('started_at')->nullable();

            $table->timestamp('finished_at')->nullable();

            $table->timestamp('wa_notified_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wash_queues');
    }
};
