<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResourceActivityAnswersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('resource_activity_answers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('enlist_lesson_resource_id');
            $table->longText('response');

            $table->foreign('enlist_lesson_resource_id')->references('id')->on('enlist_lesson_resources')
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
        Schema::dropIfExists('resource_activity_answers');
    }
}
