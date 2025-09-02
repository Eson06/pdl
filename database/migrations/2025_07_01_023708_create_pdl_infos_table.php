<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pdl_infos', function (Blueprint $table) {
            $table->id();
            $table->string('reference');
            $table->string('reporting_agency');
            $table->string('address_ragency');
            $table->string('prison_number')->unique();
            $table->string('category');
            $table->string('allias');
            $table->string('present_address');
            $table->string('permanent_address');
            $table->string('sex');
            $table->string('civil_status');
            $table->string('birthdate');
            $table->string('birth_place');
            $table->string('height');
            $table->string('weight');
            $table->string('build');
            $table->string('eye');
            $table->string('hair');
            $table->string('complexion');
            $table->string('nationality');
            $table->string('acr_number');
            $table->string('religion');
            $table->string('education');
            $table->string('occupation');
            $table->string('bertillion_marks');
            $table->string('name_next_kin');
            $table->string('relationship');
            $table->string('address_next_kin');
            $table->string('firstname');
            $table->string('lastname');
            $table->string('middlename')->nullable();
            $table->string('profile_picture')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pdl_infos');
    }
};
