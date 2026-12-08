<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_monthly_rates', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('property_id');

            $table->foreign('property_id')
                ->references('id')
                ->on('properties')
                ->onDelete('cascade');

            $table->unsignedTinyInteger('month');
            $table->decimal('rental_value_couple', 10, 2)->nullable();
            $table->decimal('value_aditional', 10, 2)->nullable();

            $table->timestamps();

            $table->unique(['property_id', 'month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_monthly_rates');
    }
};
