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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique()->index();
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->text('concept')->nullable();
            $table->string('location')->nullable(); // e.g. "Palm Hills, New Cairo"
            $table->decimal('area_sqm', 8, 2)->nullable(); // e.g. 450.00
            $table->string('architectural_style')->nullable(); // e.g. "Japandi", "Warm Minimalist", "Neo-Classic"
            $table->string('service_type')->nullable(); // e.g. "Turnkey Execution", "Interior Architecture", "Full Fit-Out"
            $table->year('year')->nullable();
            $table->string('client_name')->nullable();
            $table->boolean('is_published')->default(true)->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->integer('sort_order')->default(0)->index();
            $table->string('cover_image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
