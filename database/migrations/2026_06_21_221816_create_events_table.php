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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Organizer
            $table->string('name'); // Event Name
            $table->string('type'); // Event Type (Wedding, Graduation, etc.
            $table->date('date'); // Event Date
            $table->time('time')->nullable(); // Event Time
            $table->string('venue'); // Venue
            $table->text('description')->nullable(); // Description
            $table->integer('expected_guests')->nullable(); // Expected Guests
            $table->string('status')->default('active'); // active, archived, cancelled
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
