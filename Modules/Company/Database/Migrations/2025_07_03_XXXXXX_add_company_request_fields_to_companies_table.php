<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCompanyRequestFieldsToCompaniesTable extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->tinyInteger('company_request_status')->default(0)->comment('0=pending, 1=approved, 2=denied');
            $table->boolean('is_active')->default(false);
            $table->string('deny_note')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['company_request_status', 'is_active', 'deny_note']);
        });
    }
}

