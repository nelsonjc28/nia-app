<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('groups', function (Blueprint $table) {
            $table->index('parent_group_id');
        });

        Schema::table('images', function (Blueprint $table) {
            $table->string('thumbnail')->nullable()->after('object_key');
            $table->string('thumbnail_object_key')->nullable()->after('thumbnail');
            $table->index(['imageable_type', 'imageable_id']);
            $table->index('object_key');
        });
    }

    public function down(): void
    {
        Schema::table('groups', function (Blueprint $table) {
            $table->dropIndex(['parent_group_id']);
        });

        Schema::table('images', function (Blueprint $table) {
            $table->dropIndex(['imageable_type', 'imageable_id']);
            $table->dropIndex(['object_key']);
            $table->dropColumn(['thumbnail', 'thumbnail_object_key']);
        });
    }
};
