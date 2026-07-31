<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\Workspace;
use App\Models\Task;

class DashboardController extends Controller
{

    public function index()
    {

        $workspaces = Workspace::with('tasks')
            ->where('user_id', Auth::id())
            ->get();


        $tasks = Task::all();



        // API DEL CLIMA

        $apiKey = env('WEATHER_API_KEY');


        $response = Http::get(
            "https://api.openweathermap.org/data/2.5/weather",
            [

                'q' => 'Tulancingo,Hidalgo,MX',

                'appid' => $apiKey,

                'units' => 'metric',

                'lang' => 'es'

            ]
        );


        $weather = $response->json();



        return view('dashboard', compact(
            'workspaces',
            'tasks',
            'weather'
        ));

    }

}
