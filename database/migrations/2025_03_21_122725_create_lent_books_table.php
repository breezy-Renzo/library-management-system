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
        Schema::create('lent_books', function (Blueprint $table) {
            $table->id('lent_book_ID');
            $table->unsignedBigInteger('user_ID'); // removed afer that gave migration error
            $table->foreign('user_ID')->references('user_ID')->on('users')->onDelete('cascade');
            $table->string('user_name');
            $table->string('name_of_book');
            $table->timestamp('return_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lent_books');
    }
};
