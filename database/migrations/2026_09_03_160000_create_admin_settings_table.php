<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name', 100)->default('BamaStages');
            $table->string('contact_email', 100)->default('bamastages2@gmail.com');
            $table->string('contact_phone', 20)->nullable()->default('+223 73 50 50 18');
            $table->string('site_url', 255)->nullable()->default('https://www.bamastages.ml');
            $table->timestamps();
        });

        // Insérer les valeurs par défaut
        \DB::table('admin_settings')->insert([
            'site_name' => 'BamaStages',
            'contact_email' => 'bamastages2@gmail.com',
            'contact_phone' => '+223 73 50 50 18',
            'site_url' => 'https://www.bamastages.ml',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_settings');
    }
};
