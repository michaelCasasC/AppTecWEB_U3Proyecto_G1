<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Restaurant;

class HomeController
{
    public function index(): void
    {
        $restaurants = Restaurant::all();
        view('home.index', [
            'restaurants' => $restaurants,
            'user' => $_SESSION['user'] ?? null,
        ]);
    }

    public function about(): void
    {
        view('home.about', [
            'user' => $_SESSION['user'] ?? null,
        ]);
    }
}
