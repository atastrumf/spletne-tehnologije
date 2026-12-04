<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return 'Knjižnica – vaje pri predmetu Spletne tehnologije';
    }

    public function greet(string $ime)
    {
        return 'Pozdravljen, ' . e($ime) . '!';
    }

    public function info()
    {
        return [
            'aplikacija' => 'Knjižnica',
            'laravel' => app()->version(),
            'cas' => now()->toDateTimeString(),
        ];
    }
}