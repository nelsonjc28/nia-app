<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEnlistLessonIdInExamAttempTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('exam_attempts', function (Blueprint $table) {
            $table->unsignedBigInteger('enlist_lesson_id')->after('quantity')->nullable();

            $table->foreign('enlist_lesson_id')->references('id')->on('enlist_lessons')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('exam_attemp', function (Blueprint $table) {
            $table->dropForeign(['enlist_lesson_id']);
            $table->dropColumn('enlist_lesson_id');
        });
    }
}
