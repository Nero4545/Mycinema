<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('halls', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->unsignedSmallInteger('total_rows');
            $table->unsignedSmallInteger('seats_per_row');
            $table->timestamps();
        });

        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('genre', 100)->nullable();
            $table->unsignedSmallInteger('duration')->nullable();
            $table->date('release_date')->nullable();
            $table->string('poster')->nullable(); // path relative to /public
            $table->timestamps();
        });

        Schema::create('screenings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movie_id')->constrained()->cascadeOnDelete();
            $table->foreignId('hall_id')->constrained()->cascadeOnDelete();
            $table->dateTime('starts_at')->index();
            $table->decimal('price', 6, 2);
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('screening_id')->constrained()->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('email');
            $table->json('seat_list'); // snapshot: [{row, seat, type, price}] — kept even after cancellation
            $table->decimal('total_price', 8, 2);
            $table->enum('status', ['confirmed', 'cancelled'])->default('confirmed');
            $table->timestamps();
        });

        Schema::create('seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('screening_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('row_number');
            $table->unsignedSmallInteger('seat_number');
            $table->enum('type', ['standard', 'premium'])->default('standard');
            $table->enum('status', ['available', 'booked'])->default('available');
            $table->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();

            $table->unique(['screening_id', 'row_number', 'seat_number']);
            $table->index(['screening_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seats');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('screenings');
        Schema::dropIfExists('movies');
        Schema::dropIfExists('halls');
    }
};
