<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSoftdeletesToCoursesUsersGroups extends Migration
{
    private array $tables = [
        'categories',
        'subcategories',
        'courses',
        'chapters',
        'lessons',
        'videos',
        'pdfs',
        'compresseds',
        'reads',
        'activities',
        'responses',
        'resources',
        'certificates',
        'enlists',
        'enlist_lessons',
        'users',
        'groups',
        'group_images',
    ];

    public function up(): void
    {
        foreach ($this->tables as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table, 'deleted_at')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->softDeletes();
                });
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'deleted_at')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->dropSoftDeletes();
                });
            }
        }
    }
}
