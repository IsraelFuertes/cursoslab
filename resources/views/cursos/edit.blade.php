<h1>Editar Curso</h1>

<form method="POST" action="/cursos/{{ $curso->id }}">
    @csrf

    <label>Nombre:</label>
    <input type="text" name="nombre" value="{{ $curso->nombre }}"><br>

    <label>Descripción:</label>
    <textarea name="descripcion">{{ $curso->descripcion }}</textarea><br>

    <button type="submit">Actualizar</button>
</form>
