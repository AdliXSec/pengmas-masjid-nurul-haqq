<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('about_pages', function (Blueprint $table) {
            if (! Schema::hasColumn('about_pages', 'vision')) {
                $table->text('vision')->nullable()->after('intro_description');
            }

            if (! Schema::hasColumn('about_pages', 'mission')) {
                $table->text('mission')->nullable()->after('vision');
            }
        });

        Schema::table('tpq_pages', function (Blueprint $table) {
            if (! Schema::hasColumn('tpq_pages', 'vision')) {
                $table->text('vision')->nullable()->after('summary');
            }

            if (! Schema::hasColumn('tpq_pages', 'mission')) {
                $table->text('mission')->nullable()->after('vision');
            }
        });
    }

    public function down(): void
    {
        Schema::table('about_pages', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['vision', 'mission'],
                fn (string $column) => Schema::hasColumn('about_pages', $column),
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });

        Schema::table('tpq_pages', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['vision', 'mission'],
                fn (string $column) => Schema::hasColumn('tpq_pages', $column),
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
