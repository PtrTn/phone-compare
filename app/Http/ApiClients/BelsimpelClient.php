<?php

namespace App\Http\ApiClients;

use Illuminate\Support\Facades\Http;

class BelsimpelClient
{
    public function findPhone(string $query): array
    {
        $response = Http::get('https://www.belsimpel.nl/API/vergelijk/HardwareAndGroupSearch', [
           'q' => $query,
           'ht' => 'p',
           'c' => 'c',
        ]);

        $productGroupsData = $response->json('product_groups');

        $productGroups = [];
        foreach ($productGroupsData as $productGroupData) {
            $productGroups[$productGroupData['id']] = $productGroupData['title'];
        }

        return $productGroups;
    }

    public function getToken(): string
    {
        $response = Http::withHeaders([
            'accept' => 'application/json',
            'accept-language' => 'en-US,en;q=0.8',
        ])
            ->get(
                'https://www.belsimpel.nl/API/vergelijk/Exchange',
                [
                    'response_type' => 'token',
                    'client_id' => 'nl.belsimpel.public.web',
                    'scope' => 'AllesVergelijkerSearch',
                ]
            );

        return $response->json('token');
    }

    public function findDeals(string $phoneGroup, int $minimumStorage, string $token)
    {
        // todo, loop pages

        $response = Http::withHeaders([
            'accept' => '*/*',
            'accept-language' => 'en-US,en;q=0.8',
        ])
            ->withToken($token)
            ->get(
                'https://www.belsimpel.nl/API/vergelijk/v1.4/WebSearch',
                [
                    'resultaattype' => 'toestel_abonnement',
                    'brand[0]' => 'Samsung',
                    'phone_group[0]' => $phoneGroup,
                    'maximum_month_price' => 10,
                    'offer[0]' => 'Special+deals',
                    'format' => 'json_html_decoded',
                    'minimum_storage_size' => (string)$minimumStorage,
                    'pagina' => 1,
                ]
            );

        return $response->json('results');
    }
}
