<h1>Editar Ciclo Formativo</h1>

<!-- Formulario de edición de un ciclo formativo existente -->
<form action="{{ route('ciclos-formativos.update', $ciclo->id) }}" method="POST">

    <!-- Token de seguridad en Laravel -->
    @csrf
    <!-- INdica que la petición es de tipo PUT (actualización) -->
    @method('PUT')

    <label>Nombre:</label>
    <input type="text" name="nombre" value="{{ $ciclo->nombre }}"><br>

    <label>Familia Profesional:</label>
    <input type="text" name="familia_profesional" value="{{ $ciclo->familia_profesional }}"><br>

    <label>Grado:</label>
    <input type="text" name="grado" value="{{ $ciclo->grado }}"><br>

    <label>Modalidad:</label>
    <input type="text" name="modalidad" value="{{ $ciclo->modalidad }}"><br>

    <label>Decreto Referencia:</label>
    <input type="text" name="decreto_referencia" value="{{ $ciclo->decreto_referencia }}"><br>

    <label>Activo:</label>
    <select name="activo">
        <option value="1" {{ $ciclo->activo ? 'selected' : '' }}>Sí</option>
        <option value="0" {{ !$ciclo->activo ? 'selected' : '' }}>No</option>
    </select><br>

    <button type="submit">Actualizar</button>
</form>
