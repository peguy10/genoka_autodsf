<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // related with user and declaration model
    public function up(): void
    {
        Schema::create('data__accounts', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('user_id')->unsigned()->comment('ID of the user');
            $table->bigInteger('declaration_id')->unsigned()->comment('ID of the declaration');
            $table->string('data_type');
            $table->string('data_source');
            $table->string('file_origin');
            // user foreign key
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            // declaration foreign key
            $table->foreign('declaration_id')->references('id')->on('declarations')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data__accounts');
    }
};
