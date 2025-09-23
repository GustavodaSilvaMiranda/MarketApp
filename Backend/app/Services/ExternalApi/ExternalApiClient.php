<?php

namespace App\Services\ExternalApi;

use Illuminate\Support\Facades\Http;

class ExternalApiClient
{
    protected string $baseUrl;
    protected string $apiKey;

    public function __construct()
    {
        // 🇬🇧 Load API base URL and key from config
        // 🇪🇸 Cargar la URL base y la clave de la API desde la configuración
        $this->baseUrl = config('services.external_api.url');
        $this->apiKey = config('services.external_api.key');
    }

    public function searchMarkets(?string $query): array
    {
        // 🇬🇧 Call API to search markets
        // 🇪🇸 Llamar a la API para buscar mercados
        $response = $this->baseRequest()->get("{$this->baseUrl}/search/markets", $query);
        return $response->json();
    }

    public function housingEventCounts(int $parcl_id): array
    {
        // 🇬🇧 Call API to get housing event counts
        // 🇪🇸 Llamar a la API para obtener conteos de vivienda
        $response = $this->baseRequest()->get("{$this->baseUrl}/market_metrics/{$parcl_id}/housing_event_counts");
        return $response->json();
    }

    public function housingEventPrices(int $parcl_id): array
    {
        // 🇬🇧 Call API to get housing event prices
        // 🇪🇸 Llamar a la API para obtener precios de vivienda
        $response = $this->baseRequest()->get("{$this->baseUrl}/market_metrics/{$parcl_id}/housing_event_prices");
        return $response->json();
    }

    protected function baseRequest(): \Illuminate\Http\Client\PendingRequest
    {
        // 🇬🇧 Base request with headers (auth + JSON)
        // 🇪🇸 Solicitud base con headers (auth + JSON)
        return Http::withHeaders([
            'Authorization' => $this->apiKey,
            'Accept'        => 'application/json',
        ]);
    }
}
