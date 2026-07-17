<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resolved_complaints', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('ward');
            $table->string('department');
            $table->string('category');
            $table->string('location');
            $table->date('resolved_on');
            $table->string('resolution_time');
            $table->string('before_image_url');
            $table->string('after_image_url');
            $table->text('description');
            $table->string('reported_by');
            $table->date('reported_on');
            $table->text('action_taken')->nullable();
            $table->text('note')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resolved_complaints');
    }
};
