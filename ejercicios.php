<?php
// ==============================================
// EJERCICIOS DE LÓGICA CON ESTRUCTURAS DE DATOS
// Autor: Omar Arévalo
// Módulo 4 - Actividad 3
// ==============================================

// ----------------------
// 1. Problema de Lista Invertida
// ----------------------
function invertirLista($array) {
    return array_reverse($array);
}

$lista = [1, 2, 3, 4, 5];
echo "1. Lista invertida: \n";
print_r(invertirLista($lista));
echo "\n\n";

// ----------------------
// 2. Problema de Suma de Números Pares
// ----------------------
function sumaPares($array) {
    $suma = 0;
    foreach ($array as $num) {
        if ($num % 2 == 0) {
            $suma += $num;
        }
    }
    return $suma;
}

$numeros = [1, 2, 3, 4, 5, 6, 7, 8];
echo "2. Suma de números pares: " . sumaPares($numeros) . "\n\n";

// ----------------------
// 3. Problema de Frecuencia de Caracteres
// ----------------------
function frecuenciaCaracteres($cadena) {
    $resultado = [];
    $longitud = strlen($cadena);

    for ($i = 0; $i < $longitud; $i++) {
        $caracter = $cadena[$i];
        if (isset($resultado[$caracter])) {
            $resultado[$caracter]++;
        } else {
            $resultado[$caracter] = 1;
        }
    }
    return $resultado;
}

$texto = "hola mundo";
echo "3. Frecuencia de caracteres en '$texto':\n";
print_r(frecuenciaCaracteres($texto));
echo "\n\n";

// ----------------------
// 4. Problema de Bucle Anidado (Pirámide de asteriscos)
// ----------------------
function imprimirPiramide($altura) {
    for ($i = 1; $i <= $altura; $i++) {
        // Espacios
        for ($j = $i; $j < $altura; $j++) {
            echo " ";
        }
        // Asteriscos
        for ($k = 1; $k <= (2 * $i - 1); $k++) {
            echo "*";
        }
        echo "\n";
    }
}

echo "4. Pirámide de asteriscos:\n";
imprimirPiramide(5);
echo "\n";

?>
