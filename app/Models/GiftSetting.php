<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiftSetting extends Model
{
    protected $fillable = [
        'greeting',
        'cover_prompt',
        'cover_image',
        'pin_code',
        'pin_hint',
        'success_title',
        'success_subtitle',
        'success_button',
        'letter_title',
        'letter_body',
        'corner_photo',
        'polaroid_1_image',
        'polaroid_1_caption',
        'polaroid_2_image',
        'polaroid_2_caption',
        'polaroid_3_image',
        'polaroid_3_caption',
        'qr_url',
    ];

    /**
     * Return the active gift configuration, seeding defaults on first load.
     */
    public static function current(): self
    {
        $setting = self::first();

        if ($setting) {
            return $setting;
        }

        return self::create([
            'greeting' => 'hi, love!',
            'cover_prompt' => 'click the flowers to proceed',
            'pin_code' => '1216',
            'pin_hint' => 'Hint: Our special day',
            'success_title' => 'Yey, you did it!',
            'success_subtitle' => "you're so good:)",
            'success_button' => 'claim your surprise here',
            'letter_title' => 'Merry Christmas, My Love!',
            'letter_body' => "My Love,\n\nMerry Christmas! As the holidays arrive, I find myself thinking about how lucky I am to have you by my side. This year has been filled with so many highs and lows, yet having you in my corner made every single moment worth it. You truly are the best gift I could ever ask for.\n\nI want to thank you from the bottom of my heart for your endless patience, warmth, and the way you always make me feel loved. Your laughter is my favorite sound, and even the simplest days turn into my happiest memories whenever I spend them with you.\n\nMerry Christmas to the person who holds my whole heart—I love you more than words could ever express.",
            'polaroid_1_caption' => 'LOVE',
            'polaroid_2_caption' => 'Us',
            'polaroid_3_caption' => 'Christmas',
            'qr_url' => 'http://192.168.100.69:8000',
        ]);
    }
}
