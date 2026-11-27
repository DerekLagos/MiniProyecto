<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Eliminar Director</h1>
    <form action="/director/{{$eliminado->id}}" method="POST">
        @csrf
        @METHOD ('DELETE')
        <label for="">Id</label>
        <input type="text" name="id" id="id" value="{{$eliminado->id}}">
        <label for="">Nombre</label>
        <input type="text" name="nombre" id="nombre" value="{{$eliminado->nombre}}">
        <label for="">Pais de Origen</label>
        <input type="text" name="paisorigen" id="paisorigen" value="{{$eliminado->paisorigen}}">
        <label for="">Fecha de Nacimiento</label>
        <input type="text" name="fechanacimiento" id="fechanacimiento" value="{{$eliminado->fechanacimiento}}">
        <input type="Submit" value="Eliminar">
    </form>
</body>
</html>