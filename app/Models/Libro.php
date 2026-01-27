<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    static $cods_genero = [
        ''   => '',
        'NV' => 'Novela',
        'RM' => 'Realismo mágico',
        'SP' => 'Suspense',
        'MT' => 'Misterio',
        'CF' => 'Ciencia ficción',
        'FT' => 'Fantasía',
        'DS' => 'Distopía',
        'HR' => 'Terror',
        'AV' => 'Aventura',
        'DM' => 'Drama',
        'RO' => 'Romance',
        'HI' => 'Histórico'
    ];
}
