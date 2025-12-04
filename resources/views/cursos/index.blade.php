<h1>Lista de Cursos</h1>

<a href="/cursos/create">Crear curso</a>

<ul>
@foreach($cursos as $curso)
    <li>
        <strong>{{ $curso->nombre }}</strong> - {{ $curso->descripcion }}
        | <a href="/cursos/{{ $curso->id }}/edit">Editar</a>
        | <a href="/cursos/{{ $curso->id }}/delete">Eliminar</a>
    </li>
@endforeach
</ul>
