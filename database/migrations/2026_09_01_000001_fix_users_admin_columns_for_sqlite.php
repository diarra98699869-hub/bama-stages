<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'role_user')) {
                $table->string('role_user', 20)->default('Stagiaire');
            }

            if (! Schema::hasColumn('users', 'admin_status')) {
                $table->string('admin_status', 20)->nullable();
            }

            if (! Schema::hasColumn('users', 'is_super_admin')) {
                $table->boolean('is_super_admin')->default(false);
            }

            if (! Schema::hasColumn('users', 'cv_path')) {
                $table->string('cv_path', 255)->nullable();
            }

            if (! Schema::hasColumn('users', 'mode_theme')) {
                $table->string('mode_theme', 10)->default('clair');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = ['role_user', 'admin_status', 'is_super_admin', 'cv_path', 'mode_theme'];

            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
