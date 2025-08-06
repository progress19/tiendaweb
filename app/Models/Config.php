<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Config extends Model
{
    protected $connection = 'eucatigre';
    protected $table = 'config';
    
    protected $fillable = [
        'destinatarios',
        'external_reference',
        'textoCheckout',
        'textoEmail',
        'textoNoReserva',
        'reservas',
        'textoCheckoutE',
        'textoEmailE',
        'textoNoReservaE',
        'reservasE'
    ];

    protected $casts = [
        'reservas' => 'boolean',
        'reservasE' => 'boolean',
    ];

    /**
     * Get the checkout text for the specified language
     */
    public static function getTextoCheckout($language = 'es')
    {
        $config = static::first();
        
        if (!$config) {
            return null;
        }
        
        return $language === 'en' ? $config->textoCheckoutE : $config->textoCheckout;
    }
}