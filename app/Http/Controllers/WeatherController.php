<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{

    public function index()
    {

        $apiKey = env('WEATHER_API_KEY');

        $response = Http::get(
            'https://api.openweathermap.org/data/2.5/weather',
            [
                'q' => 'Tulancingo,Hidalgo,MX',
                'appid' => $apiKey,
                'units' => 'metric',
                'lang' => 'es',
            ]
        );

        $weather = $response->json();

       dd($weather);
    }

}
