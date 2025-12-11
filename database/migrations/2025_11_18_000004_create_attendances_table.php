<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->increments('Attendance_ID');
            $table->unsignedInteger('Participant_ID');
            $table->unsignedInteger('Session_ID');
            $table->string('status')->nullable();

            $table->timestamps();

            $table->foreign('Participant_ID')->references('Participant_ID')->on('participants')->onDelete('cascade');
            $table->foreign('Session_ID')->references('Session_ID')->on('training_sessions')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('attendances');
    }
};
