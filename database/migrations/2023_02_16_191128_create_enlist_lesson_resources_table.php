<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEnlistLessonResourcesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enlist_lesson_resources', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('status_lesson_id');
            $table->unsignedBigInteger('enlist_resource_id');
            $table->unsignedBigInteger('lesson_id');

            $table->foreign('status_lesson_id')->references('id')->on('status_lessons')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('enlist_resource_id')->references('id')->on('enlist_resources')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('lesson_id')->references('id')->on('lessons')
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
        Schema::dropIfExists('enlist_lesson_resources');
    }
}
