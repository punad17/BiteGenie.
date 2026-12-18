<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('recipes', function(Blueprint $table){ $table->id(); $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); $table->foreignId('category_id')->constrained()->restrictOnDelete(); $table->string('title',150); $table->string('slug',180)->unique(); $table->text('description'); $table->jsonb('ingredients'); $table->jsonb('instructions'); $table->unsignedSmallInteger('cooking_time'); $table->boolean('is_default')->default(false)->index(); $table->timestamps(); $table->index(['user_id','created_at']); }); } public function down(): void { Schema::dropIfExists('recipes'); } };
