@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4 text-blue-700">
        Profil de {{ $employee->first_name }} {{ $employee->last_name }}
    </h1>

    <ul class="space-y-2">
        <li><strong>Nom :</strong> {{ $employee->last_name }}</li>
        <li><strong>Prénom :</strong> {{ $employee->first_name }}</li>
        <li><strong>Email :</strong> {{ $employee->email }}</li>
        <li><strong>Poste :</strong> {{ $employee->position }}</li>
    </ul>

    <div class="mt-6 flex space-x-4">
        <a href="{{ route('employees.index') }}" 
           class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">
           Retour
        </a>

        <a href="{{ route('employees.edit', $employee) }}" 
           class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
           Modifier
        </a>

        <form action="{{ route('employees.destroy', $employee) }}" method="POST" onsubmit="return confirm('Supprimer cet employé ?')" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit" 
                    class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                Supprimer
            </button>
        </form>
    </div>
</div>
@endsection
