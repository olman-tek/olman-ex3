@extends('layouts.app')

@section('contenido')
    <h1>Iniciar sesión</h1>
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <label for="name">Nombre de usuario</label>
        <input id="name" name="name" type="text"
               value="{{ old('name') }}" required>

        <label for="password">Contraseña</label>
        <input id="password" name="password" type="password" required>

        <button type="submit">Ingresar</button>
    </form>
@endsection