<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ver Director</h1>
    <form action="">
        <label for="">Nombre</label>
        <input type="text" name="nombre" id="nombre" value="{{$ver->nombre}}">
        <label for="">Pais de Origen</label>
        <input type="text" name="paisorigen" id="paisorigen" value="{{$ver->paisorigen}}">
        <label for="">Fecha de Nacimiento</label>
        <input type="text" name="fechanacimiento" id="fechanacimiento" value="{{$ver->fechanacimiento}}">
    </form>
</body>
</html>