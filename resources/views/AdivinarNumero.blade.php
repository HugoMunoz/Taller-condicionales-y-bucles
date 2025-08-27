<!DOCTYPE html>
<html>
<head>
    <title>Ejercicio 1 - Adivinar el Número aleatorio</title>
</head>
<body>
    <h1>Adivina el Número entre (1 al 70)</h1>

    @if (isset($mensaje))
        <p><strong>{{ $mensaje }}</strong></p>
    @endif

    <form method="POST" action="{{ route('adivinar.verificar') }}">
        @csrf
        <label>Escribe un número:</label>
        <input type="number" name="numero" min="1" max="70" required>
        <button type="submit">Adivinar</button>
    </form>

    @if (session()->has('intentos'))
        <p>Intentos: {{ session('intentos') }}</p>
    @endif
</body>
</html>