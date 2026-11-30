<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Duplikat dari add_role_to_users_table sebelumnya; hanya menambah jika belum ada.
        if (! Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role')->default('customer');
            });
        }
    }

    public function down(): void
    {
        // Sengaja kosong: kolom dimiliki migration pertama.
    }
};