<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResourceFinalSurveysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('resource_final_surveys', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('enlist_resource_id');
            $table->mediumText('q1');
            $table->integer('q2');
            $table->integer('q3');
            $table->integer('q4');
            $table->integer('q5');
            $table->integer('q6');
            $table->integer('q7');
            $table->integer('q8');
            $table->integer('q9');
            $table->mediumText('q10');
            $table->mediumText('q3_explanation');
            $table->mediumText('q4_explanation');
            $table->mediumText('q5_explanation');
            $table->mediumText('q6_explanation');
            $table->mediumText('q7_explanation');
            $table->mediumText('q8_explanation');
            $table->mediumText('q9_explanation');
            $table->foreign('enlist_resource_id')->references('id')->on('enlist_resources')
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
        Schema::dropIfExists('resource_final_surveys');
    }
}
