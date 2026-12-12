<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('external_id')->unique();
            $table->string('name')->index();
            $table->text('image_url')->nullable();
            $table->longText('description');
            $table->enum('category', ['monster', 'spell', 'trap'])->index();
            $table->string('card_type', 100)->index();
            $table->string('monster_type', 100)->nullable()->index();
            $table->string('race', 100)->nullable()->index();
            $table->string('attribute', 20)->nullable()->index();
            $table->unsignedTinyInteger('level')->nullable()->index();
            $table->integer('atk')->nullable();
            $table->integer('def')->nullable();
            $table->date('release_date')->nullable();
            $table->string('source', 100)->default('YGOPRODeck API + Goat Format card pool');
            $table->text('source_url')->nullable();
            $table->timestamp('source_updated_at')->nullable();
            $table->timestamps();
            $table->index(['category', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
