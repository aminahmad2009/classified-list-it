<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->string('contact_method')->default('chat_and_phone');
            $table->string('phone')->nullable();
            $table->boolean('phone_visible')->default(true);
            $table->boolean('is_featured')->default(false);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->string('seller_type')->default('private');
        });
    }

    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropColumn(['contact_method', 'phone', 'phone_visible', 'is_featured']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('seller_type');
        });
    }
};
