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
       Schema::create('album', function (Blueprint $table) {
    $table->id('AlbumID');
    $table->unsignedBigInteger('UserID');
    $table->string('NamaAlbum');
    $table->text('Deskripsi')->nullable();
    $table->date('TanggalDibuat');

    $table->foreign('UserID')->references('UserID')->on('users')->onDelete('cascade');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('album');
    }
};
