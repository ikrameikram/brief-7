@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Liste des employés</h1>

<table class="min-w-full bg-white rounded shadow">
    <thead>
        <tr class="bg-gray-200 text-left">
            <th class="py-2 px-4">Nom</th>
            <th class="py-2 px-4">Prénom</th>
            <th class="py-2 px-4">Email</th>
            <th class="py-2 px-4">Poste</th>
            <th class="py-2 px-4">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($employees as $employee)
        <tr class="border-b">
            <td class="py-2 px-4">{{ $employee->last_name }}</td>
            <td class="py-2 px-4">{{ $employee->first_name }}</td>
            <td class="py-2 px-4">{{ $employee->email }}</td>
            <td class="py-2 px-4">{{ $employee->position }}</td>
            <td class="py-2 px-4 space-x-2">
                <a href="{{ route('employees.show', $employee) }}" class="text-blue-500 hover:underline">Voir</a>
                <a href="{{ route('employees.edit', $employee) }}" class="text-yellow-500 hover:underline">Modifier</a>
                <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500 hover:underline">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
