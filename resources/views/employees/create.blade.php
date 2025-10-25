@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Ajouter un employé</h1>

<form action="{{ route('employees.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
    @csrf

    <div>
        <label class="block mb-1">Prénom</label>
        <input type="text" name="first_name" value="{{ old('first_name') }}" class="w-full border rounded p-2">
        @error('first_name')<p class="text-red-500 text-sm">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block mb-1">Nom</label>
        <input type="text" name="last_name" value="{{ old('last_name') }}" class="w-full border rounded p-2">
        @error('last_name')<p class="text-red-500 text-sm">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded p-2">
        @error('email')<p class="text-red-500 text-sm">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block mb-1">Poste</label>
        <input type="text" name="position" value="{{ old('position') }}" class="w-full border rounded p-2">
        @error('position')<p class="text-red-500 text-sm">{{ $message }}</p>@enderror
    </div>

    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Ajouter</button>
</form>
@endsection
