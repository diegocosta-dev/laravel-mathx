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

            $operation = $operations[array_rand($operations)];

            $numberOne = rand($min, $max);
            $numberTwo = rand($min, $max);

            $exercise = '';
            $soluction = '';

            switch($operation) {
                case 'sum';
                    $exercise = "$numberOne + $numberTwo =";
                    $soluction = $numberOne + $numberTwo;
                    break;
                case 'subtraction';
                    $exercise = "$numberOne - $numberTwo =";
                    $soluction = $numberOne - $numberTwo;
                    break;
                case 'multiplication';
                    $exercise = "$numberOne x $numberTwo =";
                    $soluction = $numberOne * $numberTwo;
                    break;
                case 'division';
                    if ($numberTwo == 0) {
                        $numberTwo = 1;
                    }

                    $exercise = "$numberOne : $numberTwo =";
                    $soluction = $numberOne / $numberTwo;
                    break;
            }

            if(is_float($soluction)) {
                $soluction = round($soluction,2);
            }

            $exercises[] = [
                'operation' => $operation,
                'exercise_number' => $index,
                'exercise' => $exercise,
                'soluction' => "$exercise $soluction",
            ];
        }

        return view('operations', ['exercises' => $exercises]);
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
