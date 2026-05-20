<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courier', function (Blueprint $table) {
            $table->id();
            $table->string('sendername');
            $table->string('senderemail');
            $table->string('receivername');
            $table->string('receiveremail');
            $table->string('phoneno');
            $table->text('address');
            $table->string('status')->default('pending');
            $table->unsignedBigInteger('rider_id')->nullable();
            $table->foreign('rider_id')
            ->references('id')
            ->on('users')
            ->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courier');
    }
};