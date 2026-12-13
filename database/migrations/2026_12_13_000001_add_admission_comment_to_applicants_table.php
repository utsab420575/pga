<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applicants', function (Blueprint $table) {
            // Head/admin note on the admission decision, shown to the applicant
            $table->text('admission_comment')
                  ->nullable()
                  ->default(null)
                  ->after('admission_approve');
        });
    }

    public function down(): void
    {
        Schema::table('applicants', function (Blueprint $table) {
            $table->dropColumn('admission_comment');
        });
    }
};
