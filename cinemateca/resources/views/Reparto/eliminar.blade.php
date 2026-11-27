<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Eliminar Reparto</h1>
    <form action="/reparto/{{$eliminado->id}}" method="POST">
        @csrf
        @METHOD ('DELETE')
        <label for="">Id</label>
        <input type="text" name="id" id="id" value="{{$eliminado->id}}">
        <label for="">Nombre de Personaje</label>
        <input type="text" name="nombrepersonaje" id="nombrepersonaje" value="{{$eliminado->nombrepersonaje}}">
        <label for="">Id Pelicula</label>
        <input type="text" name="codigopelicula" id="codigopelicula" value="{{$eliminado->codigopelicula}}">
        <label for="">Id Actor</label>
        <input type="text" name="codigoactor" id="codigoactor" value="{{$eliminado->codigoactor}}">
        <input type="Submit" value="Eliminar">
    </form>
</body>
</html>