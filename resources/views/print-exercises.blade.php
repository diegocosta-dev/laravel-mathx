<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Exercícios de Matemática ({{ config('app.name', 'Laravel') }})</title>
    <style>
        body {
            font-family: sans-serif;
        }
        ol {
            padding-left: 20px;
        }
        ol.columns-2 {
            columns: 2;
        }
        .exercise {
            font-size: 20px;
        }
        .solution {
            font-size: 12px;
        }
    </style>
</head>
<body>
    <h1>Exercícios de Matemática ({{ config('app.name', 'Laravel') }})</h1>
    <hr>

    <ol class="{{ count($exercises) > 10 ? 'columns-2' : '' }}">
        @foreach ($exercises as $exercise)
            <li>
                <p class="exercise">{{ $exercise['exercise'] }}</p>
            </li>
        @endforeach
    </ol>

    <hr>

    <h3 class="solution">Soluções</h3>
    <ol class="{{ count($exercises) >= 10 ? 'columns-2' : '' }}">
        @foreach ($exercises as $exercise)
            <li>
                <p class="solution">{{ $exercise['solution'] }}</p>
            </li>
        @endforeach
    </ol>
</body>
</html>
