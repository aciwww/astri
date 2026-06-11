<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // ← WAJIB ADA INI

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('CREATE TABLE projects_backup AS SELECT * FROM projects');
        Schema::drop('projects');
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('project_title');
            $table->string('project_url')->nullable();
            $table->text('description');
            $table->string('thumbnail')->nullable();
            $table->timestamps();
        });
        DB::statement('INSERT INTO projects SELECT * FROM projects_backup');
        Schema::drop('projects_backup');
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};