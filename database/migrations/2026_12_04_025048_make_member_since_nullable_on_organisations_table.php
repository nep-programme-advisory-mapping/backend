<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Existing years are kept as they are; new/edited organisations may leave it empty.
        Schema::table('organisations', function (Blueprint $table) {
            $table->integer('member_since')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Column must be non-null again: fill blanks from the year the record was created.
        DB::table('organisations')
            ->whereNull('member_since')
            ->update(['member_since' => DB::raw('YEAR(COALESCE(created_at, NOW()))')]);

        Schema::table('organisations', function (Blueprint $table) {
            $table->integer('member_since')->nullable(false)->change();
        });
    }
};
