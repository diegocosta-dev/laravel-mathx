<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class MainController extends Controller
{
    public function home(): View
    {
        return view('home');
    }

    public function generateExercises(Request $request): View
    {
        // form validation

        $request->validate([
            'check_sum'=> 'required_without_all:check_subtraction,check_multiplication,check_division',
            'check_subtraction'=> 'required_without_all:check_sum,check_multiplication,check_division',
            'check_multiplication'=> 'required_without_all:check_sum,check_subtraction,check_division',
            'check_division'=> 'required_without_all:check_sum,check_subtraction,check_multiplication',
            'number_one'=> 'required|integer|min:0|max:999|lt:number_two',
            'number_two'=> 'required|integer|min:0|max:999',
            'number_exercises'=> 'required|integer|min:5|max:50',
        ]);

        $operations = [];
        if ($request->check_sum) { $operations[] = 'sum'; }
        if ($request->check_subtraction) { $operations[] = 'subtraction'; }
        if ($request->check_multiplication) { $operations[] = 'multiplication'; }
        if ($request->check_division) { $operations[] = 'division'; }

        $min = $request->number_one;
        $max = $request->number_two;
        
        $numberExercises = $request->number_exercises;

        $exercises = [];

        for($index = 1; $index <= $numberExercises; $index++ ) {
            $exercises[] = $this->generateExercise($index, $operations, $min, $max);
        }

        // place exercises in session
        $request->session()->put('exercises', $exercises);
        // session('exercises', $exercises);

        return view('operations', ['exercises' => $exercises]);
    }

    public function printExercises()
    {
        // check if exercises are in session
        if(!session()->has('exercises')) {
            return redirect()->route('home')->with('error', 'no exercises founded.');
        }

        $exercises = session('exercises');

        return view('print-exercises', ['exercises' => $exercises]);
    }

    public function exportExercises(): void
    {
        echo "Export Exercises";
    }

    private function generateExercise($index, $operations, $min, $max): array
    {
        $operation = $operations[array_rand($operations)];

        $numberOne = rand($min, $max);
        $numberTwo = rand($min, $max);

        $exercise = '';
        $solution = '';

        switch($operation) {
            case 'sum';
                $exercise = "$numberOne + $numberTwo =";
                $solution = $numberOne + $numberTwo;
                break;
            case 'subtraction';
                $exercise = "$numberOne - $numberTwo =";
                $solution = $numberOne - $numberTwo;
                break;
            case 'multiplication';
                $exercise = "$numberOne x $numberTwo =";
                $solution = $numberOne * $numberTwo;
                break;
            case 'division';
                if ($numberTwo == 0) {
                    $numberTwo = 1;
                }

                $exercise = "$numberOne : $numberTwo =";
                $solution = $numberOne / $numberTwo;
                break;
        }

        if(is_float($solution)) {
            $solution = round($solution,2);
        }

        return [
            'operation' => $operation,
            'exercise_number' => $index,
            'exercise' => $exercise,
            'solution' => "$exercise $solution",
        ];
    }
}
