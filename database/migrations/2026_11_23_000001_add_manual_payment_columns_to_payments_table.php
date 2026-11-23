<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // 'applicant' = normal online payment, 'university_member' = admin-made manual payment
            $table->enum('payment_type', ['applicant', 'university_member'])
                  ->default('applicant')
                  ->after('applicant_id');

            // path to uploaded permission document (only for university_member payments)
            $table->string('document')->nullable()->after('payment_type');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['payment_type', 'document']);
        });
    }
};
