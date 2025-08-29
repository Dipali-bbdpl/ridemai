<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();

            // Basic business details
            $table->string('business_name');
            $table->string('business_email')->unique();
            $table->string('business_phone');
            $table->string('business_address');
            
            // Document + TIN
            $table->string('business_registration_document'); // file path
            $table->string('tin_number');

            // Optional contact person
            $table->string('contact_person_name')->nullable();

            // Fleet type (taxi, lh_vehicle, both)
            $table->enum('fleet_type', ['taxi', 'lh_vehicle', 'both']);

            // Auth fields (optional if separate)
            $table->string('password');
            $table->rememberToken();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
