<?php

namespace App\Http\Controllers;

use App\Services\ExternalApi\ExternalApiService;
use Illuminate\Http\Request;

class MarketController extends Controller
{
    public function __construct(protected ExternalApiService $api)
    {
        // 🇬🇧 Injects ExternalApiService
        // 🇪🇸 Inyecta ExternalApiService
    }

    public function search(Request $request)
    {
        // 🇬🇧 Search markets (from query string)
        // 🇪🇸 Buscar mercados (desde query string)
        $query = $request->getQueryString();
        $response = $this->api->search($query);
        return  response()->json($response);
    }

    public function counts($parcl_id)
    {
        // 🇬🇧 Get housing event counts by market id
        // 🇪🇸 Obtener conteos de eventos de vivienda por id de mercado
        $response = $this->api->housingEventCounts($parcl_id);
        return response()->json($response);
    }
    
    public function prices($parcl_id)
    {
        // 🇬🇧 Get housing event prices by market id
        // 🇪🇸 Obtener precios de eventos de vivienda por id de mercado
        $response = $this->api->housingEventPrices($parcl_id);
        return response()->json($response);
    }
}
