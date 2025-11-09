// ============================================
// EJERCICIO 1: SERIE FIBONACCI
// ============================================

/**
 * Genera los primeros n términos de la serie Fibonacci
 * 
 * @param int $n Cantidad de términos a generar
 * @return array Arreglo con los términos de la serie
 */

<?php
function generarFibonacci($n) {
    // Array para almacenar la serie
    $fibonacci = [];
    
    // Validar que n sea mayor a 0
    if ($n <= 0) {
        return $fibonacci;
    }
    
    // Si n es 1, solo retornamos el primer término
    if ($n == 1) {
        $fibonacci[] = 0;
        return $fibonacci;
    }
    
    // Inicializar los dos primeros términos
    $fibonacci[0] = 0;
    $fibonacci[1] = 1;
    
    // Generar los términos restantes
    // Cada término es la suma de los dos anteriores
    for ($i = 2; $i < $n; $i++) {
        $fibonacci[$i] = $fibonacci[$i - 1] + $fibonacci[$i - 2];
    }
    
    return $fibonacci;
}


echo "========================================\n";
echo "EJERCICIO 1: SERIE FIBONACCI\n";
echo "========================================\n\n";

// Probar con diferentes valores
$n = 10;
$serieFibonacci = generarFibonacci($n);
echo "Los primeros $n términos de Fibonacci son:\n";
echo implode(", ", $serieFibonacci) . "\n\n";

$n2 = 15;
$serieFibonacci2 = generarFibonacci($n2);
echo "Los primeros $n2 términos de Fibonacci son:\n";
echo implode(", ", $serieFibonacci2) . "\n\n";