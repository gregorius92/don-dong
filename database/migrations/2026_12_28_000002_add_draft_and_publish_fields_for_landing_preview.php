<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('banners', 'is_published')) {
            Schema::table('banners', function (Blueprint $table) {
                $table->boolean('is_published')->default(true)->after('is_active');
            });
        }

        if (!Schema::hasColumn('landing_page_contents', 'draft_payload')) {
            Schema::table('landing_page_contents', function (Blueprint $table) {
                $table->longText('draft_payload')->nullable()->after('ingredients_content_en');
            });
        }
    }

    public function down()
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->dropColumn('is_published');
        });

        Schema::table('landing_page_contents', function (Blueprint $table) {
            $table->dropColumn('draft_payload');
        });
    }
};
