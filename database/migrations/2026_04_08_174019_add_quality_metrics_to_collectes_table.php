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
        Schema::table('collectes', function (Blueprint $table) {
            $table->decimal('temperature', 4, 1)->nullable()->after('qualite'); // °C
            $table->decimal('acidite', 4, 2)->nullable()->after('temperature'); // °D
            $table->integer('bacteries')->nullable()->after('acidite'); // UFC/ml
            $table->decimal('matiere_grasse', 4, 2)->nullable()->after('bacteries'); // %
            $table->decimal('proteines', 4, 2)->nullable()->after('matiere_grasse'); // %
            $table->decimal('lactose', 4, 2)->nullable()->after('proteines'); // %
            $table->text('notes_qualite')->nullable()->after('lactose');
            $table->enum('status_qualite', ['pending', 'approved', 'rejected'])->default('pending')->after('notes_qualite');
            $table->decimal('score_qualite', 5, 2)->nullable()->after('status_qualite');
            $table->timestamp('analyse_date')->nullable()->after('score_qualite');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('collectes', function (Blueprint $table) {
            $table->dropColumn([
                'temperature',
                'acidite',
                'bacteries',
                'matiere_grasse',
                'proteines',
                'lactose',
                'notes_qualite',
                'status_qualite',
                'score_qualite',
                'analyse_date'
            ]);
        });
    }
};
