<h1>Crear Curso</h1>

<form method="POST" action="/cursos">
    @csrf

    <label>Nombre:</label>
    <input type="text" name="nombre"><br>

    <label>Descripción:</label>
    <textarea name="descripcion"></textarea><br>

    <button type="submit">Guardar</button>
</form>
