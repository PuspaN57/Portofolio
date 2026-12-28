<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel transaksi versi lama punya kolom user_id wajib yang tidak pernah diisi aplikasi.
        if (Schema::hasColumn('personal_savings_transactions', 'user_id')
            && DB::table('personal_savings_transactions')->count() === 0) {
            Schema::drop('personal_savings_transactions');
        }

        (require __DIR__.'/2026_12_20_142930_create_personal_savings_goals_table.php')->up();
        (require __DIR__.'/2026_12_20_143001_create_personal_savings_transactions_table.php')->up();
    }
};
