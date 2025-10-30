<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rick and Morty API - Laravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800">

    <div class="container mx-auto px-4 py-10">
        <h1 class="text-4xl font-bold text-center mb-8 text-blue-700">Personajes de Rick and Morty</h1>

        {{-- BUSCADOR --}}
        <form method="GET" action="{{ url('/') }}"
            class="bg-white shadow-md rounded-xl p-6 mb-10 grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4">
            <input type="text" name="name" value="{{ $filters['name'] ?? '' }}" placeholder="Nombre"
                class="border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">

            <select name="status"
                class="border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Estado</option>
                <option value="alive" {{ ($filters['status'] ?? '') == 'alive' ? 'selected' : '' }}>Alive</option>
                <option value="dead" {{ ($filters['status'] ?? '') == 'dead' ? 'selected' : '' }}>Dead</option>
                <option value="unknown" {{ ($filters['status'] ?? '') == 'unknown' ? 'selected' : '' }}>Unknown</option>
            </select>

            <input type="text" name="species" value="{{ $filters['species'] ?? '' }}" placeholder="Especie"
                class="border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">

            <input type="text" name="type" value="{{ $filters['type'] ?? '' }}" placeholder="Tipo"
                class="border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">

            <select name="gender"
                class="border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Género</option>
                <option value="female" {{ ($filters['gender'] ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                <option value="male" {{ ($filters['gender'] ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                <option value="genderless" {{ ($filters['gender'] ?? '') == 'genderless' ? 'selected' : '' }}>Genderless
                </option>
                <option value="unknown" {{ ($filters['gender'] ?? '') == 'unknown' ? 'selected' : '' }}>Unknown
                </option>
            </select>

            <div class="col-span-1 md:col-span-3 lg:col-span-5 flex justify-center gap-3 mt-2">
                <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition">Buscar</button>
                <a href="{{ url('/') }}"
                    class="bg-gray-400 text-white px-5 py-2 rounded-lg hover:bg-gray-500 transition">Limpiar</a>
            </div>
        </form>

        {{-- MENSAJE DE ERROR --}}
        @if ($error)
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-8 text-center">
                {{ $error }}
            </div>
        @endif

        {{-- RESULTADOS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($characters as $character)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                    <img src="{{ $character['image'] }}" alt="{{ $character['name'] }}"
                        class="w-full h-56 object-cover">
                    <div class="p-4">
                        <h2 class="text-lg font-semibold text-blue-700 mb-2">{{ $character['name'] }}</h2>
                        <p><strong>Estado:</strong> {{ $character['status'] }}</p>
                        <p><strong>Especie:</strong> {{ $character['species'] }}</p>
                        <p><strong>Género:</strong> {{ $character['gender'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- PAGINACIÓN --}}
        @if (!empty($info))
            <div class="flex justify-center items-center mt-10 space-x-4">
                @php
                    function getPageNumber($url)
                    {
                        if (!$url) {
                            return null;
                        }
                        $query = parse_url($url, PHP_URL_QUERY);
                        parse_str($query, $params);
                        return $params['page'] ?? null;
                    }
                    $prevPage = getPageNumber($info['prev'] ?? null);
                    $nextPage = getPageNumber($info['next'] ?? null);
                @endphp

                @if ($prevPage)
                    <a href="{{ url()->current() . '?' . http_build_query(array_merge($filters, ['page' => $prevPage])) }}"
                        class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">← Anterior</a>
                @endif

                <span class="px-4 py-2 bg-gray-200 rounded">
                    Página actual: {{ $page }}
                </span>

                @if ($nextPage)
                    <a href="{{ url()->current() . '?' . http_build_query(array_merge($filters, ['page' => $nextPage])) }}"
                        class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Siguiente →</a>
                @endif
            </div>
        @endif
    </div>

</body>

</html>
