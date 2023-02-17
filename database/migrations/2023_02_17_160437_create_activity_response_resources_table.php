<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActivityResponseResourcesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('activity_response_resources', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('enlist_lesson_resource_id');
            $table->unsignedBigInteger('response_id');
            $table->longText('selected_option');

            $table->foreign('enlist_lesson_resource_id')->references('id')->on('enlist_lesson_resources')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreign('response_id')->references('id')->on('responses')
                ->onUpdate('cascade')
                ->onDelete('cascade');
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
        Schema::dropIfExists('activity_response_resources');
    }
}
