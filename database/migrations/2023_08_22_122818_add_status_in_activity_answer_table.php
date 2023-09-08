<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusInActivityAnswerTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('activity_answers', function (Blueprint $table) {
            $table->string('status')->after('enlist_lesson_id')/* ->default('') */->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('activity_answers', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
}
