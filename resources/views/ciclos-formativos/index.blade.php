<h1>Listado de Ciclos Formativos</h1>

<!-- Enlace para crear un nuevo ciclo formativo -->
<a href="{{ route('ciclos-formativos.create') }}">Crear nuevo ciclo</a>

<!-- Formulario de busqueda y filtrado -->
<form action="{{ route('ciclos-formativos.index') }}" method="GET">
    <input type="text" name="buscar" placeholder="Buscar..." value="{{ request('buscar') }}">

    <select name="activo">
        <option value="">Todos</option>
        <option value="1" {{ request('activo') === '1' ? 'selected' : '' }}>Activos</option>
        <option value="0" {{ request('activo') === '0' ? 'selected' : '' }}>Inactivos</option>
    </select>

    <button type="submit">Buscar</button>
    <a href="{{ route('ciclos-formativos.index') }}">Limpiar</a>
</form>

<br>

<!-- Tabla que muestra el listado de ciclos formativos -->
<table border="1">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Familia Profesional</th>
        <th>Grado</th>
        <th>Modalidad</th>
        <th>Decreto Referencia</th>
        <th>Activo</th>
        <th>Acciones</th>
    </tr>

    @foreach($ciclos as $ciclo)
    <tr>
        <td>{{ $ciclo->id }}</td>
        <td>{{ $ciclo->nombre }}</td>
        <td>{{ $ciclo->familia_profesional }}</td>
        <td>{{ $ciclo->grado }}</td>
        <td>{{ $ciclo->modalidad }}</td>
        <td>{{ $ciclo->decreto_referencia }}</td>
        <td>{{ $ciclo->activo ? 'Sí' : 'No' }}</td>
        <td>
            <!-- Enlace para editar el ciclo formativo -->
            <a href="{{ route('ciclos-formativos.edit', $ciclo->id) }}">Editar</a>

            <!-- Enlace para eliminar el ciclo -->
            <form action="{{ route('ciclos-formativos.destroy', $ciclo->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')

                <button type="submit" onclick="return confirm('¿Seguro que quieres eliminar este ciclo formativo?')">
                    Eliminar
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

<!-- Paginación de resultados -->
{{ $ciclos->links() }}
