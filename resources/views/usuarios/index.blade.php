@extends('layouts.app')

@section('titulo', 'Usuarios')

@section('contenido')
    <h1>Usuarios del sistema</h1>
    <p><a href="{{ route('usuarios.create') }}" role="button">+ Nuevo usuario</a></p>

    @if(session('ok'))
        <article style="border-left: 4px solid var(--pico-primary); padding: 0.75rem 1rem;">
            {{ session('ok') }}
        </article>
    @endif

    @if(session('error'))
        <article style="border-left: 4px solid #c62828; padding: 0.75rem 1rem;">
            {{ session('error') }}
        </article>
    @endif

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Ficha médica</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($usuarios as $u)
                <tr>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->nombreRol() }}</td>
                    <td>{{ $u->personalMedico?->apellidos ?? '—' }}</td>
                    <td class="acciones">
                        <a href="{{ route('usuarios.edit', $u) }}">Editar</a>
                        @unless ($u->is(auth()->user()))
                            <form method="POST" action="{{ route('usuarios.destroy', $u) }}" onsubmit="return confirm('¿Eliminar a este usuario?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="secondary">Eliminar</button>
                            </form>
                        @endunless
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $usuarios->links() }}
@endsection