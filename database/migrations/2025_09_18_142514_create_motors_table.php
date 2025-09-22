<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('motors', function (Blueprint $table) {
        $table->id();
        $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
        $table->string('brand');
        $table->enum('type_cc', ['100cc','125cc','150cc']);
        $table->string('plate_number')->unique();
        $table->enum('status', ['available','disewa','perawatan'])->default('available');
        $table->decimal('base_price', 12, 2)->nullable(); // harga dasar pemilik
        $table->string('photo')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('motors');
    }
};