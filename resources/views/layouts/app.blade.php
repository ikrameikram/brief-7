<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Employés</title>
    @vite('resources/css/app.css') <!-- si tu utilises Tailwind via Vite -->
</head>
<body class="bg-gray-100 text-gray-800">
    <nav class="bg-blue-600 p-4 text-white">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('employees.index') }}" class="font-bold text-lg">Employés</a>
            <a href="{{ route('employees.create') }}" class="bg-white text-blue-600 px-4 py-2 rounded hover:bg-gray-100">Ajouter</a>
        </div>
    </nav>

    <div class="container mx-auto mt-6">
        @if(session('success'))
            <div class="bg-green-200 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>
