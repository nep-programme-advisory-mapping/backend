<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Indirect beneficiaries is optional: empty is stored as NULL (not 0).
        // Existing values are kept as they are.
        Schema::table('programme_entries', function (Blueprint $table) {
            $table->integer('indirect_beneficiaries')->nullable()->default(null)->change();
        });
    }

    public function down(): void
    {
        DB::table('programme_entries')->whereNull('indirect_beneficiaries')->update(['indirect_beneficiaries' => 0]);

        Schema::table('programme_entries', function (Blueprint $table) {
            $table->integer('indirect_beneficiaries')->nullable(false)->default(0)->change();
        });
    }
};
