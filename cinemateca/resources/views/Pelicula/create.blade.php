<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Crear Pelicula</h1>
    
        <form action="/pelicula" method="POST">

            <label for="">Titulo</label>
            <input type="text" name="titulo" id="titulo">
            <label for="">Año</label>
            <input type="text" name="año" id="año">
            <label for="">Nacionalidad</label>
            <input type="text" name="nacionalidad" id="nacionalidad">
            <label for="">Cinematografia</label>
            <input type="text" name="cinematografia" id="cinematografia">
            <label for="">Idioma</label>
            <input type="text" name="idioma" id="idioma">
            <label for="">Clasificacion</label>
            <input type="text" name="clasificacion" id="clasificacion">
            <label for="">Resumen</label>
            <input type="text" name="resumen" id="resumen">
            <label for="">Observacion</label>
            <input type="text" name="observacion" id="observacion">
            <label for="">Id Director</label>
            <input type="text" name="codigodirector" id="codigodirector">
            <input type="Submit" value="Guardar">
        </form>
</body>
</html>