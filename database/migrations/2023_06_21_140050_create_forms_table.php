<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('forms', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('periode_id')->nullable();
            $table->float('ipk');
            $table->integer('achievement');
            $table->float('salary');
            $table->integer('semester');
            $table->enum('status', ['pending', 'reject', 'accept'])->nullable();
            $table->string('ktm')->nullable();
            $table->string('proof_achievement')->nullable();
            $table->string('proof_beasiswa')->nullable();
            $table->string('proof_salary')->nullable();
            $table->string('recommendation')->nullable();
            $table->string('kk')->nullable();
            $table->string('transcript_ipk')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('periode_id')->references('id')->on('periodes');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('forms');
    }
};
