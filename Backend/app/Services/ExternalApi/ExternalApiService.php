<?php
namespace App\Services\ExternalApi;

use App\Exceptions\ExternalApiException;
use Illuminate\Support\Facades\Log;

class ExternalApiService
{
    public function __construct(protected ExternalApiClient $client)
    {
        // 🇬🇧 Injects the client to call the external API
        // 🇪🇸 Inyecta el cliente para llamar a la API externa
    }

    public function search(?string $query): array
    {
        // 🇬🇧 Search markets by query
        // 🇪🇸 Buscar mercados por consulta
        try {
            return $this->client->searchMarkets($query);
        } catch (\Exception $e) {
            Log::error('Failed to search markets', [
                'query' => $query,
                'error' => $e->getMessage(),
            ]);

            throw ExternalApiException::requestFailed('Could not fetch markets.');
        }
    }

    public function housingEventCounts(int $id): array
    {
        // 🇬🇧 Get housing event counts by market id
        // 🇪🇸 Obtener conteos de eventos de vivienda por id de mercado
        try {
            return $this->client->housingEventCounts($id);
        } catch (\Exception $e) {
            Log::error('Failed to fetch housing event counts', [
                'id' => $id,
                'error' => $e->getMessage(),
            ]);

            throw ExternalApiException::requestFailed('Could not fetch housing event counts.');
        }
    }

    public function housingEventPrices(int $id): array
    {
        // 🇬🇧 Get housing event prices by market id
        // 🇪🇸 Obtener precios de eventos de vivienda por id de mercado
        try {
            return $this->client->housingEventPrices($id);
        } catch (\Exception $e) {
            Log::error('Failed to fetch housing event prices', [
                'id' => $id,
                'error' => $e->getMessage(),
            ]);

            throw ExternalApiException::requestFailed('Could not fetch housing event prices.');
        }
    }
}
