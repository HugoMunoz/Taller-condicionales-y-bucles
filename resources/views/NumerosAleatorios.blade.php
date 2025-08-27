<!DOCTYPE html>
<html>
<head>
    <title>Ejercicio 5 - Análisis de Números Aleatorios</title>
</head>
<body>
    <h1>Números Aleatorios (1 al 70)</h1>

    <p><strong>Lista generada:</strong> {{ implode(', ', $numeros) }}</p>

    <h3>Los resultados fueron los Siguientes:</h3>
    <ul>
        <li><strong>a.</strong> Contar Números impares y múltiplos de 8: {{ $imparesMultiplos8 }}</li>
        <li><strong>b.</strong> Promedio de los números pares: {{ number_format($promedioPares, 2) }}</li>
        <li><strong>c.</strong> El número mayor múltiplo de 7: {{ $mayorMultiplo7 ?? 'Ninguno' }}</li>
        <li><strong>d.</strong> Se generaron:
            <ul>
                <li>Número 6: {{ $frecuencias[6] }}</li>
                <li>Número 11: {{ $frecuencias[11] }}</li>
                <li>Número 17: {{ $frecuencias[17] }}</li>
            </ul>
        </li>
    </ul>

    <form method="GET" action="/numeros">
        <button type="submit">Generar otra lista</button>
    </form>
</body>
</html>