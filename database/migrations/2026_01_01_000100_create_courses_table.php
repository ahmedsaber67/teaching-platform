<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('track', 20)->default('baccalaureate')->index();
            $table->string('level')->nullable();
            $table->string('code', 10)->nullable();
            $table->string('summary');
            $table->text('description')->nullable();
            $table->json('objectives')->nullable();
            $table->unsignedSmallInteger('session_count')->default(0);
            $table->unsignedSmallInteger('session_minutes')->default(60);
            $table->string('status', 20)->default('coming-soon')->index();
            $table->boolean('is_published')->default(false)->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
