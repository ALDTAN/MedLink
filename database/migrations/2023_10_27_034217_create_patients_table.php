<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePatientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('family_name');
            $table->string('name');
            $table->date('birthday');
            $table->integer('age');
            $table->string('gender');
            $table->string('address');
            $table->string('mobile');
            $table->string('telephone');
            $table->string('email');
            $table->double('height_feets');
            $table->double('height_inches');
            $table->double('height_cen');
            $table->double('weight');
            $table->string('nic');
            $table->string('occupation');
            $table->integer('status');
            $table->string('fingerprint_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('patients');
    }
}
