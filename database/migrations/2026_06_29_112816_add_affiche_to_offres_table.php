<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('offres', function (Blueprint $table) {
            $table->string('affiche_path')->nullable()->after('desc_offre');
            $table->text('desc_offre')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('offres', function (Blueprint $table) {
            $table->dropColumn('affiche_path');
            $table->text('desc_offre')->nullable(false)->change();
        });
    }
};