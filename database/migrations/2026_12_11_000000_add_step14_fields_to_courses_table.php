<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('code')->nullable()->change();
            $table->unsignedInteger('duration')->default(1)->after('description');
            $table->enum('difficulty', ['Easy', 'Medium', 'Hard'])->default('Medium')->after('duration');
            $table->boolean('is_active')->default(true)->after('difficulty');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['duration', 'difficulty', 'is_active']);
        });
    }
};
