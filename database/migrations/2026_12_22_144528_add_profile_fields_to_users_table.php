<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Customer identity details, checked by the admin before approving a booking
            $table->string('ic_number', 14)->nullable()->unique()->after('phone');
            $table->text('address')->nullable()->after('ic_number');
            $table->string('emergency_contact_name', 100)->nullable()->after('address');
            $table->string('emergency_contact_phone', 20)->nullable()->after('emergency_contact_name');
            // Paths to files on the private disk (storage/app/documents), not public
            $table->string('ic_image')->nullable()->after('emergency_contact_phone');
            $table->string('license_image')->nullable()->after('ic_image');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['ic_number']);
            $table->dropColumn(['ic_number', 'address', 'emergency_contact_name', 'emergency_contact_phone', 'ic_image', 'license_image']);
        });
    }
};