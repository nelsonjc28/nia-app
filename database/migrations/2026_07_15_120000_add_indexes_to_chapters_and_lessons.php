<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexesToChaptersAndLessons extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Índices para chapters
        Schema::table('chapters', function (Blueprint $table) {
            // Índice compuesto para búsquedas por curso + ordenamiento por posición
            $table->index(['course_id', 'position'], 'idx_chapters_course_position');
        });

        // Índices para lessons
        Schema::table('lessons', function (Blueprint $table) {
            // Índice compuesto para búsquedas por capítulo + ordenamiento por posición
            $table->index(['chapter_id', 'position'], 'idx_lessons_chapter_position');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('chapters', function (Blueprint $table) {
            $table->dropIndex('idx_chapters_course_position');
        });

        Schema::table('lessons', function (Blueprint $table) {
            $table->dropIndex('idx_lessons_chapter_position');
        });
    }
}
