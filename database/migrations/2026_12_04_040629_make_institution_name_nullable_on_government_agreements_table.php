<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Institution details on a government agreement are optional.
        Schema::table('government_agreements', function (Blueprint $table) {
            $table->string('institution_name')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('government_agreements')->whereNull('institution_name')->update(['institution_name' => '']);

        Schema::table('government_agreements', function (Blueprint $table) {
            $table->string('institution_name')->nullable(false)->change();
        });
    }
};
