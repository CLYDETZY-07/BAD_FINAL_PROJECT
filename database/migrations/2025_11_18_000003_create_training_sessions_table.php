<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('training_sessions', function (Blueprint $table) {
            $table->increments('Session_ID');
            $table->unsignedInteger('Coordinator_ID');
            $table->string('title');
            $table->date('date');
            $table->string('location')->nullable();

            $table->timestamps();

            $table->foreign('Coordinator_ID')->references('Coordinator_ID')->on('coordinators')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('training_sessions');
    }
};
