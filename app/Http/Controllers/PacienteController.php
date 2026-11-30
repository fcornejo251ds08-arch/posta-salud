<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePacienteRequest;
use App\Http\Requests\UpdatePacienteRequest;
use App\Models\Paciente;
use Illuminate\Http\Request;

class PacienteController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $pacientes = Paciente::when($buscar, function ($query, $buscar) {
                $query->where('dni', 'ILIKE', "%{$buscar}%")
                      ->orWhere('apellidos', 'ILIKE', "%{$buscar}%")
                      ->orWhere('nombres', 'ILIKE', "%{$buscar}%");
            })
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->paginate(10)
            ->withQueryString();

        return view('pacientes.index', compact('pacientes', 'buscar'));
    }

    public function create()
    {
        return view('pacientes.create');
    }

    public function store(StorePacienteRequest $request)
    {
        $paciente = Paciente::create($request->validated());

        return redirect()
            ->route('pacientes.show', $paciente)
            ->with('ok', 'Paciente registrado correctamente.');
    }

    public function show(Paciente $paciente)
    {
        $paciente->load(['citas.personalMedico', 'atenciones.personalMedico']);

        return view('pacientes.show', compact('paciente'));
    }

    public function edit(Paciente $paciente)
    {
        return view('pacientes.edit', compact('paciente'));
    }

    public function update(UpdatePacienteRequest $request, Paciente $paciente)
    {
        $paciente->update($request->validated());

        return redirect()
            ->route('pacientes.show', $paciente)
            ->with('ok', 'Datos del paciente actualizados.');
    }

    public function destroy(Paciente $paciente)
    {
        if ($paciente->citas()->exists() || $paciente->atenciones()->exists()) {
            return back()->with('error', 'No se puede eliminar este paciente porque tiene citas o atenciones registradas.');
        }

        $paciente->delete();

        return redirect()
            ->route('pacientes.index')
            ->with('ok', 'Paciente eliminado correctamente.');
    }
}