/ ============================================
// EJERCICIO 2: NÚMEROS PRIMOS
// ============================================

// ============================================

<?php
function esPrimo($numero) {
    // Los números menores o iguales a 1 no son primos
    if ($numero <= 1) {
        return false;
    }
    
    // El número 2 es primo
    if ($numero == 2) {
        return true;
    }
    
    // Los números pares (excepto 2) no son primos
    if ($numero % 2 == 0) {
        return false;
    }
    
    // Verificar divisibilidad desde 3 hasta la raíz cuadrada del número
    // Solo necesitamos verificar hasta la raíz cuadrada porque si un número
    // tiene un divisor mayor que su raíz cuadrada, también tiene uno menor
    for ($i = 3; $i <= sqrt($numero); $i += 2) {
        if ($numero % $i == 0) {
            return false; // Encontramos un divisor, no es primo
        }
    }
    
    // Si no encontramos divisores, el número es primo
    return true;
}

echo "========================================\n";
echo "EJERCICIO 2: NÚMEROS PRIMOS\n";
echo "========================================\n\n";

// Probar varios números
$numeros = [1, 2, 7, 10, 17, 20, 29, 30, 97, 100];
foreach ($numeros as $num) {
    $resultado = esPrimo($num) ? "SÍ es primo" : "NO es primo";
    echo "El número $num: $resultado\n";
}