<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            if (!Schema::hasColumn('user_addresses', 'label')) {
                $table->string('label')->default('Rumah')->after('user_id');
            }
            if (!Schema::hasColumn('user_addresses', 'recipient_name')) {
                $table->string('recipient_name')->nullable()->after('label');
            }
            if (!Schema::hasColumn('user_addresses', 'phone')) {
                $table->string('phone')->nullable()->after('recipient_name');
            }
            if (!Schema::hasColumn('user_addresses', 'is_primary')) {
                $table->boolean('is_primary')->default(false)->after('address');
            }
        });
    }

    public function down(): void
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            $table->dropColumn(['label', 'recipient_name', 'phone', 'is_primary']);
        });
    }
};