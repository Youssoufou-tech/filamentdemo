<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts_tables', function (Blueprint $table) {
            $table->id();
            $table->string('image')->nullable(); 
            $table->string('title'); 
            $table->string('tags')->nullable();
            $table->foreignId('author_id')->constrained('authors')->cascadeOnDelete();
            $table->text('content')->nullable();
            $table->string('status')->default('draft'); 
            $table->timestamp('publishing_date')->nullable();
            $table->softDeletes(); // 👈 add this 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts_tables');
    }
};


