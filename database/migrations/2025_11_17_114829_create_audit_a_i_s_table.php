<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // related with declaration model
    public function up(): void
    {
        Schema::create('audit_a_i_s', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('declaration_id')->unsigned()->comment('ID of the declaration');
            $table->string('risk_level');
            $table->string('message');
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
        Schema::dropIfExists('audit_a_i_s');
    }
};
