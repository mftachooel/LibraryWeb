<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('source')->default('local')->after('slug');
            $table->string('google_books_id')->nullable()->unique()->after('source');
            $table->string('google_preview_link')->nullable()->after('pdf_file');
            $table->string('google_info_link')->nullable()->after('google_preview_link');
            $table->string('google_thumbnail')->nullable()->after('google_info_link');
            $table->string('pdf_file')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropUnique(['google_books_id']);
            $table->dropColumn([
                'source',
                'google_books_id',
                'google_preview_link',
                'google_info_link',
                'google_thumbnail',
            ]);
            $table->string('pdf_file')->nullable(false)->change();
        });
    }
};
