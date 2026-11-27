<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Eliminar Actor</h1>
    <form action="/actor/{{$eliminado->id}}" method="POST">
        @csrf
        @METHOD ('DELETE')
        <label for="">Id</label>
        <input type="text" name="id" id="id" value="{{$eliminado->id}}">
        <label for="">Nombre</label>
        <input type="text" name="nombre" id="nombre" value="{{$eliminado->nombre}}">
        <label for="">Nacionalidad</label>
        <input type="text" name="nacionalidad" id="nacionalidad" value="{{$eliminado->nacionalidad}}">
        <input type="Submit" value="Eliminar">
    </form>
</body>
</html>