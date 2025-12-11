<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->increments('Report_ID');
            $table->date('Generated_Date');
            $table->unsignedInteger('Coordinator_ID');

            $table->timestamps();

            $table->foreign('Coordinator_ID')->references('Coordinator_ID')->on('coordinators')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('reports');
    }
};
