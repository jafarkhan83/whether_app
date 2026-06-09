<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather App</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #e0eaf5; margin: 0; }
        .card { background: white; padding: 35px; border-radius: 12px; box-shadow: 0 10px 15px rgba(0,0,0,0.1); width: 320px; text-align: center; }
        h2 { margin-top: 0; color: #333; }
        input[type="text"] { width: 85%; padding: 12px; margin-bottom: 15px; border: 1px solid #ccd0d5; border-radius: 6px; font-size: 16px; outline: none; }
        input[type="text"]:focus { border-color: #007bff; }
        button { padding: 12px 20px; background-color: #007bff; color: white; border: none; border-radius: 6px; cursor: pointer; width: 93%; font-size: 16px; font-weight: bold; transition: background 0.3s; }
        button:hover { background-color: #0056b3; }
        .error { color: #dc3545; margin-top: 15px; font-size: 14px; }
        .weather-info { margin-top: 25px; padding-top: 20px; border-top: 1px solid #eee; }
        .weather-info h3 { margin: 0 0 5px; color: #333; }
        .weather-info img { width: 80px; height: 80px; }
        .weather-info p { margin: 8px 0; color: #555; font-size: 16px; }
        .temp { font-size: 24px; font-weight: bold; color: #222; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Weather Lookup</h2>
        <form action="/weather" method="POST">
            @csrf
            <input type="text" name="city" placeholder="Enter city name..." required value="{{ old('city') }}">
            <br>
            <button type="submit">Get Weather</button>
        </form>

        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        @if(isset($weatherData))
            <div class="weather-info">
                <h3>{{ $weatherData['location']['name'] }}, {{ $weatherData['location']['country'] }}</h3>
                <img src="{{ $weatherData['current']['condition']['icon'] }}" alt="Weather Icon">
                <p><strong>{{ $weatherData['current']['condition']['text'] }}</strong></p>
                <p class="temp">{{ $weatherData['current']['temp_c'] }} °C</p>
                <p>Humidity: {{ $weatherData['current']['humidity'] }}%</p>
                <p>Wind: {{ $weatherData['current']['wind_kph'] }} km/h</p>
            </div>
        @endif
    </div>
</body>
</html>