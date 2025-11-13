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
        Schema::create('user_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('session_id', '255')->nullable();       // Track guest sessions
            $table->string('visitor_id', '255')->nullable();       // Persistent visitor ID
            $table->string('ip_address', '255')->nullable();       // IP of user
            $table->string('user_agent', '255')->nullable();       // Browser/Device info
            $table->string('page', '255')->nullable();             // e.g. /products/5
            $table->string('action', '255')->nullable();           // e.g. page_view, button_click
            $table->integer('time_spent')->nullable();      // time in seconds
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('city', '255')->nullable();
            $table->string('country', '255')->nullable();
            $table->json('metadata')->nullable();           // extra info like button name, device, browser, etc.
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_activity_logs');
    }
};
