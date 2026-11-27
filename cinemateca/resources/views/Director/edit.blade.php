<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Editar Director</h1>
    <form action="/director/{{$dato->id}}" method="POST">
        @csrf
        @METHOD ('PUT')
        <label for="">Id</label>
        <input type="text" name="id" id="id" value="{{$dato->id}}">
        <label for="">Nombre</label>
        <input type="text" name="nombre" id="nombre" value="{{$dato->nombre}}">
        <label for="">Pais de Origen</label>
        <input type="text" name="paisorigen" id="paisorigen" value="{{$dato->paisorigen}}">
        <label for="">Fecha de Nacimiento</label>
        <input type="text" name="fechanacimiento" id="fechanacimiento" value="{{$dato->fechanacimiento}}">
        <input type="Submit" value="Actualizar">
    </form>
</body>
</html>