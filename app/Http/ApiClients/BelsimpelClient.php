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
}
