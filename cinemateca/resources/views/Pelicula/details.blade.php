<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ver Pelicula</h1>
    <form action="">
        <label for="">Titulo</label>
        <input type="text" name="titulo" id="titulo" value="{{$ver->titulo}}">
        <label for="">Año</label>
        <input type="text" name="año" id="año" value="{{$ver->año}}">
        <label for="">Nacionalidad</label>
        <input type="text" name="nacionalidad" id="nacionalidad" value="{{$ver->nacionalidad}}">
        <label for="">Cinematografia</label>
        <input type="text" name="cinematografia" id="cinematografia" value="{{$ver->cinematografia}}">
        <label for="">Idioma</label>
        <input type="text" name="idioma" id="idioma" value="{{$ver->idioma}}">
        <label for="">Clasificacion</label>
        <input type="text" name="clasificacion" id="clasificacion" value="{{$ver->clasificacion}}">
        <label for="">Resumen</label>
        <input type="text" name="resumen" id="resumen" value="{{$ver->resumen}}">
        <label for="">Observacion</label>
        <input type="text" name="observacion" id="observacion" value="{{$ver->observacionr}}">
        <label for="">Id Director</label>
        <input type="text" name="codigodirector" id="codigodirector" value="{{$ver->codigodirector}}">
    </form>
</body>
</html>