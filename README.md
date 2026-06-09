# Laravel Weather Application

A simple, full-stack weather application built with the [Laravel](https://laravel.com/) framework. This application allows users to search for a city and view the current weather conditions, including temperature, humidity, wind speed, and a weather condition icon.

## Features

* Search current weather conditions by city name.
* Real-time weather data fetched from the [WeatherAPI](https://www.weatherapi.com/).
* Clean, responsive UI built with Blade templates and custom CSS.
* Secure API key management using Laravel's `.env` configuration.
* Form validation to ensure appropriate data input.

## Requirements

* PHP >= 8.1
* Composer
* A free API key from WeatherAPI

## Installation & Setup

1. **Clone the repository:**
   ```bash
   git clone <your-repository-url>
   cd whether_app
   ```

2. **Install dependencies:**
   ```bash
   composer install
   ```

3. **Environment Configuration:**
   Copy the example environment file and generate the application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Add your WeatherAPI Credentials:**
   Open your `.env` file and add the following variables at the bottom with your own API key:
   ```env
   WEATHER_API_KEY=your_api_key_here
   WEATHER_API_BASE_URL=http://api.weatherapi.com/v1
   ```

5. **Run the local development server:**
   ```bash
   php artisan serve
   ```

6. **Access the application:**
   Open your browser and navigate to `http://localhost:8000`.

## License

This project is open-sourced software licensed under the MIT license.
