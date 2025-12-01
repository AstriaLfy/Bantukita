<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blockchain', function (Blueprint $table) {
            $table->id();
            $table->integer('block_number')->unique();
            $table->string('previous_hash');
            $table->string('hash')->unique();
            $table->text('data');
            $table->timestamp('timestamp');
            $table->string('nonce')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blockchain');
    }
};