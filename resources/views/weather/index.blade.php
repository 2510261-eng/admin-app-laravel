<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Clima</title>

<style>

body{

background:#1b1510;
color:white;
font-family:Segoe UI;
padding:40px;

}

.card{

width:400px;

background:#2b1b12;

padding:30px;

border-radius:20px;

border:1px solid #5FA052;

}

h1{

color:#7BC96F;

}

a{

color:#7BC96F;

text-decoration:none;

}

</style>

</head>

<body>

<div class="card">

<h1>🌤 Clima actual</h1>

<h2>Tulancingo, Hidalgo</h2>

<h3>

{{ $weather['main']['temp'] }} °C

</h3>

<p>

☁ {{ $weather['weather'][0]['description'] }}

</p>

<p>

💧 Humedad: {{ $weather['main']['humidity'] }}%

</p>

<br>

<a href="{{ route('dashboard') }}">

← Regresar

</a>

</div>

</body>

</html>
