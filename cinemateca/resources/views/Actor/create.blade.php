<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Crear Actor</h1>
    <form action="/actor" method="POST">
        @csrf
        <label for="">Nombre</label>
        <input type="text" name="nombre" id="nombre">
        <label for="">Nacionalidad</label>
        <input type="text" name="nacionalidad" id="nacionalidad">
        <input type="Submit" value="Guardar">
    </form>
</body>
</html>