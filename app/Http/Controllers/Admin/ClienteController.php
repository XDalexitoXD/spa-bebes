<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Persona;
use App\Models\Cliente;
use App\Models\Hijo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $query = Cliente::with(['persona', 'hijos.persona']);

    // Filtros opcionales
    if ($request->filled('carnet')) {
        $query->whereHas('persona', fn($q) => $q->where('carnet', 'like', "%{$request->carnet}%"));
    }

    if ($request->filled('fecha_desde')) {
        $query->whereHas('persona', fn($q) => $q->whereDate('fecha_nacimiento', '>=', $request->fecha_desde));
    }

    if ($request->filled('fecha_hasta')) {
        $query->whereHas('persona', fn($q) => $q->whereDate('fecha_nacimiento', '<=', $request->fecha_hasta));
    }

    // Búsqueda global
    if ($request->filled('search')) {
        $query->whereHas('persona', fn($q) =>
            $q->where('nombres', 'like', "%{$request->search}%")
              ->orWhere('apellidos', 'like', "%{$request->search}%")
              ->orWhere('correo', 'like', "%{$request->search}%")
        );
    }

    $clientes = $query->paginate(10)->withQueryString();

    return view('admin.clientes.index', compact('clientes'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Obtener todos los hijos para poder asignarlos en el formulario (opcional)
        $hijos = Hijo::with('persona')->get();
        return view('admin.clientes.create', compact('hijos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'carnet'            => 'required|unique:personas,carnet',
            'nombres'           => 'required|string|max:255',
            'apellidos'         => 'required|string|max:255',
            'celular'           => 'nullable|string|max:20',
            'correo'            => 'nullable|email|unique:personas,correo',
            'fecha_nacimiento'  => 'required|date',
            'hijos'             => 'nullable|array', // IDs de hijos a asociar
            'hijos.*'           => 'exists:hijos,id',
        ]);

        DB::transaction(function () use ($request) {
            // Crear persona
            $persona = Persona::create([
                'carnet'           => $request->carnet,
                'nombres'          => $request->nombres,
                'apellidos'        => $request->apellidos,
                'celular'          => $request->celular,
                'correo'           => $request->correo,
                'fecha_nacimiento' => $request->fecha_nacimiento,
            ]);

            // Crear cliente asociado
            $cliente = Cliente::create(['persona_id' => $persona->id]);

            // Asociar hijos si se enviaron
            if ($request->has('hijos')) {
                $cliente->hijos()->attach($request->hijos);
            }
        });

        return redirect()->route('admin.clientes.index')->with('success', 'Cliente creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cliente $cliente)
    {
        $cliente->load('persona', 'hijos.persona');
        return view('admin.clientes.show', compact('cliente'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cliente $cliente)
    {
        $cliente->load('persona', 'hijos');
        $hijos = Hijo::with('persona')->get();
        return view('admin.clientes.edit', compact('cliente', 'hijos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cliente $cliente)
    {
        $request->validate([
            'carnet'            => 'required|unique:personas,carnet,' . $cliente->persona->id,
            'nombres'           => 'required|string|max:255',
            'apellidos'         => 'required|string|max:255',
            'celular'           => 'nullable|string|max:20',
            'correo'            => 'nullable|email|unique:personas,correo,' . $cliente->persona->id,
            'fecha_nacimiento'  => 'required|date',
            'hijos'             => 'nullable|array',
            'hijos.*'           => 'exists:hijos,id',
        ]);

        DB::transaction(function () use ($request, $cliente) {
            // Actualizar persona
            $cliente->persona->update([
                'carnet'           => $request->carnet,
                'nombres'          => $request->nombres,
                'apellidos'        => $request->apellidos,
                'celular'          => $request->celular,
                'correo'           => $request->correo,
                'fecha_nacimiento' => $request->fecha_nacimiento,
            ]);

            // Sincronizar hijos
            $cliente->hijos()->sync($request->hijos ?? []);
        });

        return redirect()->route('admin.clientes.index')->with('success', 'Cliente actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cliente $cliente)
    {
        // Eliminar el cliente (la persona se conserva, pero si deseas eliminarla también debes verificar)
        $cliente->delete();

        // Opcional: eliminar la persona si no está referenciada en otro lado
        // if (!$cliente->persona->cliente && !$cliente->persona->hijo) {
        //     $cliente->persona->delete();
        // }

        return redirect()->route('admin.clientes.index')->with('success', 'Cliente eliminado exitosamente.');
    }
}
