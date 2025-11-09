/ ============================================
// EJERCICIO 3: PALÍNDROMOS
// ============================================

/**
 * Determina si una cadena de texto es un palíndromo
 * Un palíndromo se lee igual en ambas direcciones
 * 
 * @param string $texto Cadena a evaluar
 * @return bool True si es palíndromo, False si no lo es
 */

<?php


function esPalindromo($texto) {
    // Convertir a minúsculas para comparación insensible a mayúsculas
    $textoLimpio = strtolower($texto);
    
    // Eliminar espacios y caracteres especiales
    // Solo dejamos letras y números
    $textoLimpio = preg_replace('/[^a-z0-9]/', '', $textoLimpio);
    
    // Invertir la cadena
    $textoInvertido = strrev($textoLimpio);
    
    // Comparar la cadena original con la invertida
    return $textoLimpio === $textoInvertido;
}

echo "\n========================================\n";
echo "EJERCICIO 3: PALÍNDROMOS\n";
echo "========================================\n\n";

// Probar diferentes cadenas
$palabras = [
    "reconocer",
    "anita lava la tina",
    "A man a plan a canal Panama",
    "hola mundo",
    "radar",
    "oso",
    "programacion"
];

foreach ($palabras as $palabra) {
    $resultado = esPalindromo($palabra) ? "SÍ es palíndromo" : "NO es palíndromo";
    echo "\"$palabra\": $resultado\n";
}

echo "\n========================================\n";
echo "FIN DE LAS PRUEBAS\n";
echo "========================================\n";

?>