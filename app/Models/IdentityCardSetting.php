<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IdentityCardSetting extends Model
{
    protected $fillable = [
        'school_name', 'school_address', 'school_phone', 'school_email', 'school_website',
        'logo_path', 'card_design', 'card_shape', 'card_size',
        'primary_color', 'accent_color', 'text_color', 'bg_color',
        'valid_from', 'valid_until', 'principal_name', 'principal_signature_path',
        'stamp_path', 'show_barcode', 'show_photo',
    ];

    protected $casts = [
        'show_barcode' => 'boolean',
        'show_photo'   => 'boolean',
    ];

    /**
     * Always get the single settings record, create default if missing.
     */
    public static function current(): self
    {
        return static::firstOrCreate([], [
            'school_name'   => 'Saraswati Secondary School',
            'card_design'   => 'classic',
            'card_shape'    => 'rounded',
            'card_size'     => 'standard',
            'primary_color' => '#0a1628',
            'accent_color'  => '#f0a500',
            'text_color'    => '#ffffff',
            'bg_color'      => '#ffffff',
            'show_photo'    => true,
            'show_barcode'  => false,
        ]);
    }
}
