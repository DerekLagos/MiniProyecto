<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
  </head>
  <body>
    <div class="Container">
        <h1>Lista de Peliculas</h1>
        <a href="/pelicula/create" class="theme-primary btn-solid btn-styled">Crear Pelicula</a>
    
        <table class="table table-striped">
            <thead>
                <tr>
                    <td>Codigo</td>
                    <td>Titulo</td>
                    <td>Año</td>
                    <td>Nacionalidad</td>
                    <td>Cinematografia</td>
                    <td>Idioma</td>
                    <td>Clasificacion</td>
                    <td>Resumen</td>
                    <td>Observacion</td>
                    <td>Codigo Director</td>
                    <td>Editar</td>
                    <td>Eliminar</td>
                    <td>Ver</td>
                </tr>
            </thead>
            @foreach($peliculas as $pelicula)
            <tbody>
                <td>{{$pelicula->id}}</td>
                <td>{{$pelicula->titulo}}</td>
                <td>{{$pelicula->año}}</td>
                <td>{{$pelicula->nacionalidad}}</td>
                <td>{{$pelicula->cinematografia}}</td>
                <td>{{$pelicula->idioma}}</td>
                <td>{{$pelicula->clasificacion}}</td>
                <td>{{$pelicula->resumen}}</td>
                <td>{{$pelicula->observacion}}</td>
                <td>{{$pelicula->codigodirector}}</td>
                <td><a href="/pelicula/{{$pelicula->id}}/edit" class="btn-solid theme-info">Editar</a></td>
                <td><a href="/pelicula/eliminar/{{$pelicula->id}}" class="btn-solid theme-danger">Eliminar</a></td>
                <td><a href="/pelicula/{{$pelicula->id}}" class="btn-solid theme-accent">Ver</a></td>
            </tbody>
            @endforeach
        </table>
        
    </div>
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
  </body>
</html>