<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    public function index()
    {
        return view('weather');
    }

    public function getWeather(Request $request)
    {
        $request->validate([
            'city' => 'required|string|max:255',
        ]);

        $city = $request->input('city');
        $apiKey = env('WEATHER_API_KEY');
        $baseUrl = env('WEATHER_API_BASE_URL', 'http://api.weatherapi.com/v1');

        // Fetch data from the Weather API
        $response = Http::get("{$baseUrl}/current.json", [
            'key' => $apiKey,
            'q' => $city,
            'aqi' => 'no'
        ]);

        if ($response->successful()) {
            $weatherData = $response->json();
            return view('weather', compact('weatherData'));
        }

        return view('weather')->withErrors(['city' => 'Could not fetch weather data for this city. Please check the spelling and try again.']);
    }
}