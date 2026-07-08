<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('groups') && ! $this->indexExists('groups', 'groups_parent_group_id_index')) {
            Schema::table('groups', function (Blueprint $table) {
                $table->index('parent_group_id');
            });
        }

        if (! Schema::hasTable('images')) {
            return;
        }

        Schema::table('images', function (Blueprint $table) {
            if (! Schema::hasColumn('images', 'object_key')) {
                $table->string('object_key')->nullable()->after('image');
            }

            if (! Schema::hasColumn('images', 'upload_batch_uuid')) {
                if (Schema::hasColumn('images', 'object_key')) {
                    $table->uuid('upload_batch_uuid')->nullable()->after('object_key');
                } else {
                    $table->uuid('upload_batch_uuid')->nullable();
                }
            }

            if (! Schema::hasColumn('images', 'thumbnail')) {
                if (Schema::hasColumn('images', 'object_key')) {
                    $table->string('thumbnail')->nullable()->after('object_key');
                } else {
                    $table->string('thumbnail')->nullable();
                }
            }

            if (! Schema::hasColumn('images', 'thumbnail_object_key')) {
                if (Schema::hasColumn('images', 'thumbnail')) {
                    $table->string('thumbnail_object_key')->nullable()->after('thumbnail');
                } else {
                    $table->string('thumbnail_object_key')->nullable();
                }
            }
        });

        if (! $this->indexExists('images', 'images_imageable_type_imageable_id_index')) {
            Schema::table('images', function (Blueprint $table) {
                $table->index(['imageable_type', 'imageable_id']);
            });
        }

        if (Schema::hasColumn('images', 'object_key') && ! $this->indexExists('images', 'images_object_key_index')) {
            Schema::table('images', function (Blueprint $table) {
                $table->index('object_key');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('groups') && $this->indexExists('groups', 'groups_parent_group_id_index')) {
            Schema::table('groups', function (Blueprint $table) {
                $table->dropIndex(['parent_group_id']);
            });
        }

        if (! Schema::hasTable('images')) {
            return;
        }

        if ($this->indexExists('images', 'images_imageable_type_imageable_id_index')) {
            Schema::table('images', function (Blueprint $table) {
                $table->dropIndex(['imageable_type', 'imageable_id']);
            });
        }

        if ($this->indexExists('images', 'images_object_key_index')) {
            Schema::table('images', function (Blueprint $table) {
                $table->dropIndex(['object_key']);
            });
        }

        $drop = array_values(array_filter([
            Schema::hasColumn('images', 'thumbnail') ? 'thumbnail' : null,
            Schema::hasColumn('images', 'thumbnail_object_key') ? 'thumbnail_object_key' : null,
            Schema::hasColumn('images', 'upload_batch_uuid') ? 'upload_batch_uuid' : null,
            Schema::hasColumn('images', 'object_key') ? 'object_key' : null,
        ]));

        if ($drop !== []) {
            Schema::table('images', function (Blueprint $table) use ($drop) {
                $table->dropColumn($drop);
            });
        }
    }

    private function indexExists(string $table, string $indexName): bool
    {
        $connection = Schema::getConnection();
        $database = $connection->getDatabaseName();

        $result = $connection->select(
            'SELECT 1 FROM information_schema.statistics WHERE table_schema = ? AND table_name = ? AND index_name = ? LIMIT 1',
            [$database, $table, $indexName]
        );

        return $result !== [];
    }
};
