<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('director')->nullable();
            $table->string('genre', 20)->default('drama');
            $table->string('stage', 20)->default('velik');
            $table->unsignedSmallInteger('duration');
            $table->decimal('ticket_price', 6, 2)->default(0);
            $table->boolean('is_on_program')->default(true);
            $table->date('premiere_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shows');
    }
};
