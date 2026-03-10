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
       Schema::create('komentar', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('UserID');
    $table->unsignedBigInteger('FotoID');
    $table->text('isi');

    $table->foreign('UserID')->references('UserID')->on('users')->onDelete('cascade');
    $table->foreign('FotoID')->references('FotoID')->on('foto')->onDelete('cascade');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('komentar');
    }
};
