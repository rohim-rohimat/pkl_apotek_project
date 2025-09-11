<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->renameColumn('name of pharmacy', 'pharmacy_name');
            $table->renameColumn('permission_no', 'license_no');
            $table->renameColumn('telephone', 'phone');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->renameColumn('pharmacy_name', 'name of pharmacy');
            $table->renameColumn('license_no', 'permission_no');
            $table->renameColumn('phone', 'telephone');
        });
    }
};
