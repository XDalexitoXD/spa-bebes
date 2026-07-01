<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Persona;
use App\Models\Hijo;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HijoController extends Controller
{
    public function index()
    {
        $hijos = Hijo::with('persona')->get();
        return view('admin.hijos.index', compact('hijos'));
    }

    public function create()
    {
        $clientes = Cliente::with('persona')->get(); // para asignar padres
        return view('admin.hijos.create', compact('clientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'carnet'            => 'required|unique:personas,carnet',
            'nombres'           => 'required|string|max:255',
            'apellidos'         => 'required|string|max:255',
            'celular'           => 'nullable|string|max:20',
            'correo'            => 'nullable|email|unique:personas,correo',
            'fecha_nacimiento'  => 'required|date',
            'clientes'          => 'nullable|array',
            'clientes.*'        => 'exists:clientes,id',
        ]);

        DB::transaction(function () use ($request) {
            $persona = Persona::create([
                'carnet'           => $request->carnet,
                'nombres'          => $request->nombres,
                'apellidos'        => $request->apellidos,
                'celular'          => $request->celular,
                'correo'           => $request->correo,
                'fecha_nacimiento' => $request->fecha_nacimiento,
            ]);

            $hijo = Hijo::create(['persona_id' => $persona->id]);

            if ($request->has('clientes')) {
                $hijo->clientes()->attach($request->clientes);
            }
        });

        return redirect()->route('admin.hijos.index')->with('success', 'Hijo creado exitosamente.');
    }

    public function show(Hijo $hijo)
    {
        $hijo->load('persona', 'clientes.persona');
        return view('admin.hijos.show', compact('hijo'));
    }

    public function edit(Hijo $hijo)
    {
        $hijo->load('persona', 'clientes');
        $clientes = Cliente::with('persona')->get();
        return view('admin.hijos.edit', compact('hijo', 'clientes'));
    }

    public function update(Request $request, Hijo $hijo)
    {
        $request->validate([
            'carnet'            => 'required|unique:personas,carnet,' . $hijo->persona->id,
            'nombres'           => 'required|string|max:255',
            'apellidos'         => 'required|string|max:255',
            'celular'           => 'nullable|string|max:20',
            'correo'            => 'nullable|email|unique:personas,correo,' . $hijo->persona->id,
            'fecha_nacimiento'  => 'required|date',
            'clientes'          => 'nullable|array',
            'clientes.*'        => 'exists:clientes,id',
        ]);

        DB::transaction(function () use ($request, $hijo) {
            $hijo->persona->update([
                'carnet'           => $request->carnet,
                'nombres'          => $request->nombres,
                'apellidos'        => $request->apellidos,
                'celular'          => $request->celular,
                'correo'           => $request->correo,
                'fecha_nacimiento' => $request->fecha_nacimiento,
            ]);

            $hijo->clientes()->sync($request->clientes ?? []);
        });

        return redirect()->route('admin.hijos.index')->with('success', 'Hijo actualizado exitosamente.');
    }

    public function destroy(Hijo $hijo)
    {
        $hijo->delete();
        // Opcional: eliminar persona si no está en uso
        return redirect()->route('admin.hijos.index')->with('success', 'Hijo eliminado exitosamente.');
    }
}
