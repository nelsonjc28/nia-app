<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLessonsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('state_id');
            $table->unsignedBigInteger('chapter_id');
            $table->unsignedBigInteger('lesson_type_id');
            $table->integer('position')->nullable();
            $table->string('title');
            $table->longText('instructions');

            $table->foreign('state_id')->references('id')->on('states')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('chapter_id')->references('id')->on('chapters')
                ->onUpdate('cascade')
                ->onDelete('cascade');

                $table->foreign('lesson_type_id')->references('id')->on('lesson_types')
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
        Schema::dropIfExists('lessons');
    }
}
