<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('CREATE SCHEMA IF NOT EXISTS catalogo');

        foreach (['categories', 'products'] as $table) {
            if (Schema::hasTable('public.'.$table)) {
                if (Schema::hasTable('catalogo.'.$table)) {
                    throw new RuntimeException('La tabla '.$table.' existe en public y catalogo. Revisa los datos antes de moverla.');
                }

                DB::statement('ALTER TABLE public.'.$table.' SET SCHEMA catalogo');
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        foreach (['products', 'categories'] as $table) {
            if (Schema::hasTable('catalogo.'.$table)) {
                if (Schema::hasTable('public.'.$table)) {
                    throw new RuntimeException('La tabla '.$table.' ya existe en public. No se puede devolver sin revisar los datos.');
                }

                DB::statement('ALTER TABLE catalogo.'.$table.' SET SCHEMA public');
            }
        }
    }
};
