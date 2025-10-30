<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function home(): void
    {
        echo "pagina inicial";
    }

    public function generateExercises(Request $request): void
    {
        echo "Generate Exercises";
    }

    public function printExercises(): void
    {
        echo "Print Exercises";
    }

    public function exportExercises(): void
    {
        echo "Export Exercises";
    }
}
