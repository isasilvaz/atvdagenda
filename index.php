<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Agenda de Eventos da ETEC</title>
</head>

<body>

<h1>Agenda de Eventos da ETEC</h1>

<h2>Consultar eventos (GET)</h2>

<a href="get_eventos.php">Ver eventos da ETEC</a>

<hr>
<h2>Cadastrar evento (POST)</h2>
<form action="post_eventos.php" method="POST">

<label>Título do evento:</label><br>
<input type="text" name="titulo" required><br><br>

<label>Data:</label><br>
<input type="date" name="data" required><br><br>

<label>Local:</label><br>
<input type="text" name="local" required><br><br>

<button type="submit">Cadastrar Evento</button>

</form>