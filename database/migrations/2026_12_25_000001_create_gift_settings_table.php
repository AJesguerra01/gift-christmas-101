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
        Schema::create('gift_settings', function (Blueprint $table) {
            $table->id();
            $table->string('greeting')->default('hi, love!');
            $table->string('cover_prompt')->default('click the flowers to proceed');
            $table->string('cover_image')->nullable();
            $table->string('pin_code', 4)->default('1216');
            $table->string('pin_hint')->default('Hint: Our special day');
            $table->string('success_title')->default('Yey, you did it!');
            $table->string('success_subtitle')->default("you're so good:)");
            $table->string('success_button')->default('claim your surprise here');
            $table->string('letter_title')->default('Merry Christmas, My Love!');
            $table->text('letter_body');
            $table->string('corner_photo')->nullable();
            $table->string('polaroid_1_image')->nullable();
            $table->string('polaroid_1_caption')->default('LOVE');
            $table->string('polaroid_2_image')->nullable();
            $table->string('polaroid_2_caption')->default('Us');
            $table->string('polaroid_3_image')->nullable();
            $table->string('polaroid_3_caption')->default('Christmas');
            $table->string('qr_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gift_settings');
    }
};
