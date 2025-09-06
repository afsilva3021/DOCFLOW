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
        Schema::create('templates', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('content');
            $table->string('categiry');
            $table->enum('type', ['contract', 'proposal', 'agreement', 'nda', 'other']);
            $table->enum('access', ['public', 'private'])->default('public');
            $table->enum('price_type', ['free', 'premium'])->default('free');
            $table->decimal('price', 10, 2)->nullable();
            $table->interge('uses_count')->default(0);
            $table->foreignId('created_by')->constrained('users');
            $table->json('variables')->nullable(); // Campos variáveis do template
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('category');
            $table->index('type');
            $table->index('access');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('templates');
    }
};
