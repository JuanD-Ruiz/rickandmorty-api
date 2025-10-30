<?php

namespace App\Http\Controllers\Api\RickMorty;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PersonajeController extends Controller

{
    public function index(Request $request)
    {
        // Página actual y filtros
        $page = $request->query('page', 1);
        $filters = [
            'page' => $page,
            'name' => $request->query('name'),
            'status' => $request->query('status'),
            'species' => $request->query('species'),
            'type' => $request->query('type'),
            'gender' => $request->query('gender'),
        ];

        try {
            // Llamada HTTP con filtros dinámicos
            $response = Http::withoutVerifying()->get('https://rickandmortyapi.com/api/character', array_filter($filters));

            if ($response->failed()) {
                // Si la API devuelve error (404 por ejemplo)
                return view('welcome', [
                    'characters' => [],
                    'info' => [],
                    'page' => $page,
                    'error' => 'No se encontraron personajes con esos filtros.',
                    'filters' => $filters
                ]);
            }

            $data = $response->json();

            return view('welcome', [
                'characters' => $data['results'] ?? [],
                'info' => $data['info'] ?? [],
                'page' => $page,
                'filters' => $filters,
                'error' => null
            ]);
        } catch (\Exception $e) {
            return view('welcome', [
                'characters' => [],
                'info' => [],
                'page' => $page,
                'filters' => $filters,
                'error' => 'Error al conectar con la API: ' . $e->getMessage()
            ]);
        }
    }
}
