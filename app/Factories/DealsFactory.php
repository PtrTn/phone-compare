<?php

namespace App\Factories;

use App\Dtos\Deal;
use App\Dtos\DealCollection;
use NumberFormatter;

class DealsFactory
{
    private NumberFormatter $formatter;

    public function __construct()
    {
        $this->formatter = new NumberFormatter('nl_NL', NumberFormatter::PATTERN_DECIMAL);
    }

    public function createFromJson(array $dealsJson): DealCollection
    {
        $deals = [];
        foreach ($dealsJson as $dealJson) {
            $deals[] = $this->createDealFromJson($dealJson);
        }

        return DealCollection::createFromArray($deals);
    }

    private function createDealFromJson(array $dealJson): Deal
    {
        return new Deal(
            $dealJson['pretty_name'],
            (int) $dealJson['hardware']['id'],
            $this->formatter->parse($dealJson['pretty_average_monthly_price']),
            $this->formatter->parse($dealJson['pretty_hardware_price']),
            (int) substr($dealJson['subscription']['pretty_contract_duration_in_months'], 0, 2),
            'https://www.belsimpel.nl' . $dealJson['url_path'],
        );
    }

}
