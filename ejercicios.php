<?php
// ====================================
// EJERCICIOS DE LÓGICA EN PHP
// ====================================

// ---------------- Parte 1 ----------------

// 1. Serie Fibonacci
function generarFibonacci($n) {
    $serie = [0, 1];
    for ($i = 2; $i < $n; $i++) {
        $serie[$i] = $serie[$i - 1] + $serie[$i - 2];
    }
    return array_slice($serie, 0, $n);
}

// 2. Números Primos
function esPrimo($num) {
    if ($num < 2) return false;
    for ($i = 2; $i <= sqrt($num); $i++) {
        if ($num % $i == 0) return false;
    }
    return true;
}

// 3. Palíndromos
function esPalindromo($texto) {
    $texto = strtolower(str_replace(' ', '', $texto));
    return $texto === strrev($texto);
}

// ---------------- Parte 2 ----------------

// 1. Suma de números pares
function sumaPares($numeros) {
    $suma = 0;
    foreach ($numeros as $num) {
        if ($num % 2 == 0) {
            $suma += $num;
        }
    }
    return $suma;
}

// 2. Costo de llamadas telefónicas
function costoLlamada($clave, $minutos) {
    $tarifas = [
        12 => 2.00,
        15 => 2.20,
        18 => 4.50,
        19 => 3.50,
        23 => 6.00,
        25 => 6.00,
        29 => 5.00
    ];

    if (!isset($tarifas[$clave])) {
        return "Clave inválida";
    }

    $costo = $tarifas[$clave] * $minutos;
    if ($minutos < 30) {
        $costo *= 0.9; // descuento del 10%
    }
    return $costo;
}

// 3. FizzBuzz
function fizzBuzz($n) {
    $resultado = [];
    for ($i = 1; $i <= $n; $i++) {
        if ($i % 3 == 0 && $i % 5 == 0) {
            $resultado[] = "FizzBuzz";
        } elseif ($i % 3 == 0) {
            $resultado[] = "Fizz";
        } elseif ($i % 5 == 0) {
            $resultado[] = "Buzz";
        } else {
            $resultado[] = (string)$i;
        }
    }
    return $resultado;
}

// ====================================
// PRUEBAS DE EJECUCIÓN
// ====================================

echo "----- Parte 1 -----\n";

// Fibonacci
echo "Serie Fibonacci (10 términos): ";
print_r(generarFibonacci(10));

// Primo
echo "¿El número 7 es primo?: " . (esPrimo(7) ? "Sí" : "No") . "\n";
echo "¿El número 9 es primo?: " . (esPrimo(9) ? "Sí" : "No") . "\n";

// Palíndromo
echo "¿'Anita lava la tina' es palíndromo?: " . (esPalindromo("Anita lava la tina") ? "Sí" : "No") . "\n";

echo "\n----- Parte 2 -----\n";

// Suma de pares
$numeros = [1,2,3,4,5,6,7,8,9,10];
echo "La suma de números pares es: " . sumaPares($numeros) . "\n";

// Costo de llamadas
echo "Costo llamada a Europa (25 min, clave 19): $" . costoLlamada(19, 25) . "\n";
echo "Costo llamada a Asia (40 min, clave 23): $" . costoLlamada(23, 40) . "\n";

// FizzBuzz
echo "FizzBuzz hasta 15:\n";
print_r(fizzBuzz(15));
?>
