<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('courses', function (Blueprint $table) { $table->id(); $table->string('name'); $table->string('code')->unique(); $table->text('description')->nullable(); $table->unsignedInteger('duration_weeks')->nullable(); $table->decimal('fee',10,2)->default(0); $table->timestamps(); }); }
 public function down(): void { Schema::dropIfExists('courses'); }
};
