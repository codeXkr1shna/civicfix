<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resolved_complaints', function (Blueprint $table) {
            $table->renameColumn('before_image_url', 'before_image');
            $table->renameColumn('after_image_url', 'after_image');
        });
    }

    public function down(): void
    {
        Schema::table('resolved_complaints', function (Blueprint $table) {
            $table->renameColumn('before_image', 'before_image_url');
            $table->renameColumn('after_image', 'after_image_url');
        });
    }
};
