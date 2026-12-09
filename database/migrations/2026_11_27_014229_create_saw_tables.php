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
        Schema::create('saw_criteria', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique(); // C1, C2, C3, dst.
            $table->string('name');              // Nama Kriteria (Harga, Rasa, Penjualan, dll)
            $table->enum('type', ['benefit', 'cost'])->default('benefit');
            $table->decimal('weight', 8, 4);     // Bobot (0 - 1 atau total persentase)
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        Schema::create('saw_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('criteria_id')->constrained('saw_criteria')->onDelete('cascade');
            $table->decimal('value', 10, 2)->default(0);
            $table->timestamps();

            $table->unique(['product_id', 'criteria_id']);
        });

        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'saw_score')) {
                $table->decimal('saw_score', 8, 4)->nullable()->after('stock');
            }
            if (!Schema::hasColumn('products', 'is_best_seller')) {
                $table->boolean('is_best_seller')->default(false)->after('saw_score');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'is_best_seller')) {
                $table->dropColumn('is_best_seller');
            }
            if (Schema::hasColumn('products', 'saw_score')) {
                $table->dropColumn('saw_score');
            }
        });

        Schema::dropIfExists('saw_evaluations');
        Schema::dropIfExists('saw_criteria');
    }
};
