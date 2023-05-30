<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEnlistIdToActivityNotificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('activity_notifications', function (Blueprint $table) {
            $table->unsignedBigInteger('enlist_id')->after('user_id')->nullable();

            $table->foreign('enlist_id')->references('id')->on('enlists')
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
        Schema::table('activity_notifications', function (Blueprint $table) {
            $table->dropForeign(['enlist_id']);
            $table->dropColumn('enlist_id');
        });
    }
}
