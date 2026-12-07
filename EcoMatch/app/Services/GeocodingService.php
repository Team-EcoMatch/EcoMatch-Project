<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeocodingService
{
    /**
     * Convierte una dirección de texto (y ciudad opcional) en coordenadas ['latitud' => float, 'longitud' => float].
     */
    public function obtenerCoordenadas(string $direccion, ?string $ciudad = null, string $pais = 'Colombia'): ?array
    {
        $direccion = trim($direccion);
        if ($direccion === '') {
            return null;
        }

        $partes = array_filter([
            $direccion,
            $ciudad ? trim($ciudad) : null,
            $pais !== '' ? trim($pais) : null,
        ]);

        $query = implode(', ', $partes);

        try {
            $http = Http::withHeaders([
                'User-Agent' => 'EcoMatchApp/1.0 (contacto@ecomatch.com)',
                'Accept-Language' => 'es',
            ])->timeout(5);

            if (app()->environment('local')) {
                $http = $http->withOptions(['verify' => false]);
            }

            $response = $http->get('https://nominatim.openstreetmap.org/search', [
                'q' => $query,
                'format' => 'json',
                'limit' => 1,
                'countrycodes' => 'co',
            ]);

            if ($response->successful() && !empty($response->json())) {
                $primerResultado = $response->json()[0];

                return [
                    'latitud' => (float) $primerResultado['lat'],
                    'longitud' => (float) $primerResultado['lon'],
                ];
            }
        } catch (\Throwable $e) {
            Log::warning('Error al geocodificar dirección: ' . $e->getMessage());
        }

        return null;
    }
}
