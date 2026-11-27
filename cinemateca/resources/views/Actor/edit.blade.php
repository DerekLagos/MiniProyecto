<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Editar Actor</h1>
    <form action="/actor/{{$dato->id}}" method="POST">
        @csrf
        @METHOD ('PUT')
        <label for="">Id</label>
        <input type="text" name="id" id="id" value="{{$dato->id}}">
        <label for="">Nombre</label>
        <input type="text" name="nombre" id="nombre" value="{{$dato->nombre}}">
        <label for="">Nacionalidad</label>
        <input type="text" name="nacionalidad" id="nacionalidad" value="{{$dato->nacionalidad}}">
        <input type="Submit" value="Actualizar">

    </form>
</body>
</html>