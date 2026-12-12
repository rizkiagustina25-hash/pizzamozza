<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom alamat sudah dibuat pada migration create_user_addresses_table.
    }

    public function down(): void
    {
        // Tidak menghapus kolom karena dimiliki migration sebelumnya.
    }
};