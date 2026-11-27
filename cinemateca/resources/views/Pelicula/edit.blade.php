<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Editar Pelicula</h1>
    <form action="/pelicula/{{$dato->id}}" method="POST">
        @csrf
        @METHOD ('PUT')
        <label for="">Id</label>
        <input type="text" name="id" id="id" value="{{$dato->id}}">
        <label for="">Titulo</label>
        <input type="text" name="titulo" id="titulo" value="{{$dato->titulo}}">
        <label for="">Año</label>
        <input type="text" name="año" id="año" value="{{$dato->año}}">
        <label for="">Nacionalidad</label>
        <input type="text" name="nacionalidad" id="nacionalidad" value="{{$dato->nacionalidad}}">
        <label for="">Cinematografia</label>
        <input type="text" name="cinematografia" id="cinematografia" value="{{$dato->cinematografia}}">
        <label for="">Idioma</label>
        <input type="text" name="idioma" id="idioma" value="{{$dato->idioma}}">
        <label for="">Clasificacion</label>
        <input type="text" name="clasificacion" id="clasificacion" value="{{$dato->clasificacion}}">
        <label for="">Resumen</label>
        <input type="text" name="resumen" id="resumen" value="{{$dato->resumen}}">
        <label for="">Observacion</label>
        <input type="text" name="observacion" id="observacion" value="{{$dato->observacion}}">
        <label for="">Id Director</label>
        <input type="text" name="codigodirector" id="codigodirector" value="{{$dato->codigodirector}}">
        <input type="Submit" value="Actualizar">
    </form>
</body>
</html>