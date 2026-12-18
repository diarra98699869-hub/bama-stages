<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminSetting extends Model
{
    protected $table = 'admin_settings';

    protected $fillable = [
        'site_name',
        'contact_email',
        'contact_phone',
        'site_url',
    ];

    /**
     * Récupérer les paramètres actuels (toujours le seul enregistrement)
     */
    public static function current()
    {
        return self::first() ?? self::create([
            'site_name' => 'BamaStages',
            'contact_email' => 'bamastages2@gmail.com',
            'contact_phone' => '+223 73 50 50 18',
            'site_url' => 'https://www.bamastages.ml',
        ]);
    }
}
