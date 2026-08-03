<?php

namespace App\Console\Commands;

use App\Factories\DealsFactory;
use App\Http\ApiClients\BelsimpelClient;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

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
        $phoneGroup = array_search($phoneGroupChoice, $phoneGroupOptions, true);
        if ($phoneGroup === false) {
            $this->output->error('Unable to understand phone choice');
            return -1;
        }

        $memoryOptions = [
            128000 => "\u{200B}" . '128 gb',
            256000 => "\u{200B}" . '256 gb',
            512000 => "\u{200B}" . '512 gb',
            1024000 => "\u{200B}" . '1024 gb',
        ];
        $memoryChoices = array_values($memoryOptions);
        $memoryChoice = $this->choice('How much storage should the phone have?', $memoryChoices);
        $memoryValue = array_search($memoryChoice, $memoryOptions, true);
        if ($memoryValue === false) {
            $this->output->error('Unable to understand storage choice');
            return -1;
        }

        Log::info("Retrieving token");
        $token = $belsimpelClient->getToken();
        Log::info("Retrieved token");

        /* Find deals matching criteria */
        Log::info("Looking through all pages for the best deal");
        $dealsJson = $belsimpelClient->findDeals($phoneGroup, $memoryValue, $token);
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
