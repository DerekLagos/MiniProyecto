<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ver Reparto</h1>
    <form action="">
        <label for="">Nombre de Personaje</label>
        <input type="text" name="nombrepersonaje" id="nombrepersonaje" value="{{$ver->nombrepersonaje}}">
        <label for="">Id Pelicula</label>
        <input type="text" name="codigopelicula" id="codigopelicula" value="{{$ver->codigopelicula}}">
        <label for="">Id Actor</label>
        <input type="text" name="codigoactor" id="codigoactor" value="{{$ver->codigoactor}}">
    </form>
</body>
</html>