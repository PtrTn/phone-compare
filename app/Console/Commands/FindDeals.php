<?php

namespace App\Console\Commands;

use App\Factories\DealsFactory;
use App\Http\ApiClients\BelsimpelClient;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:find-deals')]
#[Description('Find best phone and plan combination deals based on search criteria')]
class FindDeals extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(BelsimpelClient $belsimpelClient, DealsFactory $dealsFactory): int
    {
        /* Search for phone group */
        $query = $this->ask('What phone brand are you looking for?', 'Samsung s25 fe');
        $phoneGroupOptions = $belsimpelClient->findPhone($query);
        $phoneGroupChoices = array_values($phoneGroupOptions);
        $phoneGroupChoice = $this->choice('Pick one of the following options', $phoneGroupChoices, 0);
        $phoneGroup = array_search($phoneGroupChoice, $phoneGroupOptions);

        // todo: input for memory size

        /* Find deals matching criteria */
        $token = $belsimpelClient->getToken();
        $dealsJson = $belsimpelClient->findDeals($phoneGroup, 256000, $token);
        if (count($dealsJson) === 0) {
            $this->error(sprintf('Unable to find deals for %s', $phoneGroupChoice));
            return -1;
        }
        $deals = $dealsFactory->createFromJson($dealsJson);

        /* Show best deal to user */
        $bestDeal = $deals->getBestDeal();
        $this->info(sprintf(
            "Best deal found:\n%s\nPrice: %s\nUrl: %s\n",
            $bestDeal->name,
            $bestDeal->getTotalPrice(),
            $bestDeal->url,
        ));

        return 0;
    }
}
