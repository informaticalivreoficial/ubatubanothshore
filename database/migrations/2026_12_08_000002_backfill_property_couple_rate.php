<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('properties')
            ->whereNull('rental_value_couple')
            ->whereNotNull('rental_value')
            ->update(['rental_value_couple' => DB::raw('rental_value')]);
    }

    public function down(): void {}
};
