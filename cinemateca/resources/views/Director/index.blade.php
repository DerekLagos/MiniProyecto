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
            <h1>Lista de Directores</h1>
            <a href="/director/create" class="theme-primary btn-solid btn-styled">Crear Director</a>
    <table class="table table-striped">
        <thead>
            <tr>
                <td>Codigo</td>
                <td>Nombre</td>
                <td>Pais de Origen</td>
                <td>Fecha de Nacimiento</td>
                <td>Editar</td>
                <td>Eliminar</td>
                <td>Ver</td>
            </tr>
        </thead>
        @foreach($directores as $director)
        <tbody>
            <tr>
                <td>{{$director->id}}</td>
                <td>{{$director->nombre}}</td>
                <td>{{$director->paisorigen}}</td>
                <td>{{$director->fechanacimiento}}</td>
                <td><a href="/director/{{$director->id}}/edit" class="btn-solid theme-info">Editar</a></td>
                <td><a href="/director/eliminar/{{$director->id}}" class="btn-solid theme-danger">Eliminar</a></td>
                <td><a href="/director/{{$director->id}}" class="btn-solid theme-accent">Ver</a></td>
            </tr>
        </tbody>
        @endforeach
    </table>
        
    </div>
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
  </body>
</html>