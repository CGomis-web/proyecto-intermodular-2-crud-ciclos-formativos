<h1>Crear Ciclo Formativo</h1>

<!-- Muestra los errores de validación del formulario si existen -->
@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Formulario para crear un nuevo ciclo formativo -->
<form action="{{ route('ciclos-formativos.store') }}" method="POST">
    @csrf

    <label>Nombre:</label>
    <input type="text" name="nombre" value="{{ old('nombre') }}"><br>

    <label>Familia Profesional:</label>
    <input type="text" name="familia_profesional" value="{{ old('familia_profesional') }}"><br>

    <label>Grado:</label>
    <input type="text" name="grado" value="{{ old('grado') }}"><br>

    <label>Modalidad:</label>
    <input type="text" name="modalidad" value="{{ old('modalidad') }}"><br>

    <label>Decreto Referencia:</label>
    <input type="text" name="decreto_referencia" value="{{ old('decreto_referencia') }}"><br>

    <label>Activo:</label>
    <select name="activo">
        <option value="1" {{ old('activo') == '1' ? 'selected' : '' }}>Sí</option>
        <option value="0" {{ old('activo') == '0' ? 'selected' : '' }}>No</option>
    </select><br>

    <button type="submit">Guardar</button>
</form>
