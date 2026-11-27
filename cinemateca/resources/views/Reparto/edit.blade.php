<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Editar Reparto</h1>
    <form action="/reparto/{{$dato->id}}" method="POST">
        @csrf
        @METHOD ('PUT')
        <label for="">Id</label>
        <input type="text" name="id" id="id" value="{{$dato->id}}">
        <label for="">Nombre de Personaje</label>
        <input type="text" name="nombrepersonaje" id="nombrepersonaje" value="{{$dato->nombrepersonaje}}">
        <label for="">Id Pelicula</label>
        <input type="text" name="codigopelicula" id="codigopelicula" value="{{$dato->codigopelicula}}">
        <label for="">Id Actor</label>
        <input type="text" name="codigoactor" id="codigoactor" value="{{$dato->codigoactor}}">
        <input type="Submit" value="Actualizar">
    </form>
</body>
</html>