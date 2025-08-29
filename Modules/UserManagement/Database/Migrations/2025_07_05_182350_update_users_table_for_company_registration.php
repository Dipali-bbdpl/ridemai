<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Existing fields already cover:
            // first_name  = Business Name
            // phone       = Business Phone
            // email       = Business Email
            // other_documents = Business Registration Document

            // Add company-specific fields
            $table->string('business_address')->nullable()->after('other_documents');
            $table->string('contact_person_name')->nullable()->after('business_address');
            $table->enum('fleet_type', ['taxi', 'lh_vehicle', 'both'])->nullable()->after('contact_person_name');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'business_address',
                'contact_person_name',
                'fleet_type',
            ]);
        });
    }
};
