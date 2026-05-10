<?php

namespace App\Http\Controllers;

use App\Models\CicloFormativo;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCicloFormativoRequest;

class CicloFormativoController extends Controller
{
    /**
     * Display a listing of the resource.
     * Muestra el listado de ciclos formativos.
     * Incluye funcionalidad de búsqueda por texto y filtrado por estado (activo/inactivo).
     */
    public function index(Request $request)
    {
        // Creamos la consulta base sobre el modelo CicloFormativo
        $query = CicloFormativo::query();

        // Si el usuario introduce texto en el buscador, se filtra por varios campos
        if ($request->filled('buscar')) {
            $buscar = $request->buscar;

            $query->where(function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%$buscar%")
                    ->orWhere('familia_profesional', 'like', "%$buscar%")
                    ->orWhere('grado', 'like', "%$buscar%")
                    ->orWhere('modalidad', 'like', "%$buscar%")
                    ->orWhere('decreto_referencia', 'like', "%$buscar%");
            });
        }

        // FIltrado adicional por estado activo/inactivo
        if ($request->filled('activo')) {
            $query->where('activo', $request->activo);
        }

        // Se paginan los resultados (10 registros por página)
        // withQueryString() mantiene los filtros al cambiar de página
        $ciclos = $query->paginate(10)->withQueryString();

        // Se duvuelve la vista con los datos
        return view('ciclos-formativos.index', compact('ciclos'));
    }

    /**
     * Show the form for creating a new resource.
     * Muestra el formulario para crear un nuevo ciclo formativo.
     */
    public function create()
    {
        return view('ciclos-formativos.create');
    }

    /**
     * Store a newly created resource in storage.
     * Guarda un nuevo ciclo formativo en la base de datos.
     * Utiliza validación mediante Form Request.
     */
    public function store(StoreCicloFormativoRequest $request)
    {
        // Se crea el nuevo registro con los datos del formulario
        CicloFormativo::create($request->all());

        // Redirige al listado de ciclos formativos
        return redirect()->route('ciclos-formativos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     * Muestra el formulario de edición de un ciclo formativo existente.
     */
    public function edit(string $id)
    {
        // Busca el ciclo por ID o lanza error si no existe
        $ciclo = CicloFormativo::findOrFail($id);

        // Devuelve la vista de edición con los datos del ciclo
        return view('ciclos-formativos.edit', compact('ciclo'));
    }

    /**
     * Update the specified resource in storage.
     * Actualiza un ciclo formativo existente.
     * Tambien utiliza validación mediante Form Request
     */
    public function update(StoreCicloFormativoRequest $request, string $id)
    {
        // Se obtiene el ciclo a modificar
        $ciclo = CicloFormativo::findOrFail($id);

        // Se actualizan los datos con la indoemación del formulario
        $ciclo->update($request->all());

        // Redirige al listado actualizado
        return redirect()->route('ciclos-formativos.index');
    }

    /**
     * Remove the specified resource from storage.
     * Elimina un ciclo formativo de la base de datos.
     */
    public function destroy(string $id)
    {
        // Se busca el ciclo a eliminar
        $ciclo = CicloFormativo::findOrFail($id);

        // Se elimina el registro
        $ciclo->delete();

        // Redirige al listado
        return redirect()->route('ciclos-formativos.index');
    }
}
