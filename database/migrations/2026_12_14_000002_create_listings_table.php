<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('title', 100);
            $table->text('description');
            $table->integer('price_cents')->nullable();
            $table->boolean('is_free')->default(false);
            $table->string('price_type')->default('sale');
            $table->string('condition')->default('good');
            $table->string('status')->default('live');
            $table->string('location_neighbourhood');
            $table->string('location_city')->default('Chicago');
            $table->string('location_state')->default('IL');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->integer('views')->default(0);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'category_id']);
            $table->index(['status', 'created_at']);
            $table->index('is_free');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
