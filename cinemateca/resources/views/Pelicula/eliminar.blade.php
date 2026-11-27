<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Eliminar Pelicula</h1>
    <form action="/pelicula/{{$eliminado->id}}" method="POST">
        @csrf
        @METHOD ('DELETE')
        <label for="">Id</label>
        <input type="text" name="id" id="id" value="{{$eliminado->id}}">
        <label for="">Titulo</label>
        <input type="text" name="titulo" id="titulo" value="{{$eliminado->titulo}}">
        <label for="">Año</label>
        <input type="text" name="año" id="año" value="{{$eliminado->año}}">
        <label for="">Nacionalidad</label>
        <input type="text" name="nacionalidad" id="nacionalidad" value="{{$eliminado->nacionalidad}}">
        <label for="">Cinematografia</label>
        <input type="text" name="cinematografia" id="cinematografia" value="{{$eliminado->cinematografia}}">
        <label for="">Idioma</label>
        <input type="text" name="idioma" id="idioma" value="{{$eliminado->idioma}}">
        <label for="">Clasificacion</label>
        <input type="text" name="clasificacion" id="clasificacion" value="{{$eliminado->clasificacion}}">
        <label for="">Resumen</label>
        <input type="text" name="resumen" id="resumen" value="{{$eliminado->resumen}}">
        <label for="">Observacion</label>
        <input type="text" name="observacion" id="observacion" value="{{$eliminado->observacion}}">
        <label for="">Id Director</label>
        <input type="text" name="codigodirector" id="codigodirector" value="{{$eliminado->codigodirector}}">
        <input type="Submit" value="Eliminar">
    </form>
</body>
</html>