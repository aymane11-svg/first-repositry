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
        Schema::create('quality_thresholds', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('temperature_min', 4, 1)->default(2.0);
            $table->decimal('temperature_max', 4, 1)->default(6.0);
            $table->decimal('acidite_min', 4, 2)->default(6.4);
            $table->decimal('acidite_max', 4, 2)->default(7.2);
            $table->integer('bacteries_max')->default(100000);
            $table->decimal('matiere_grasse_min', 4, 2)->default(3.5);
            $table->decimal('proteines_min', 4, 2)->default(3.0);
            $table->decimal('lactose_min', 4, 2)->default(4.5);
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quality_thresholds');
    }
};
