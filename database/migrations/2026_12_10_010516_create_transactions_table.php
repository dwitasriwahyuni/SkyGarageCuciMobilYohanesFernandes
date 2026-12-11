
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('wash_queue_id')
                ->unique()
                ->constrained('wash_queues')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->decimal('total_harga', 12, 2);

            $table->enum('metode_pembayaran', [
                'tunai',
                'transfer',
                'qris'
            ])->default('tunai');

            $table->enum('status_pembayaran', [
                'belum_bayar',
                'lunas'
            ])->default('belum_bayar');

            $table->timestamp('tanggal_pembayaran')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
