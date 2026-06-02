<?php

namespace App\Console\Commands;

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
    public function handle(BelsimpelClient $belsimpelClient): int
    {
        /* Search for phone group */
        $query = $this->ask('What phone brand are you looking for?', 'Samsung s25 fe');
        $phoneGroupOptions = $belsimpelClient->findPhone($query);
        $phoneGroupChoices = array_values($phoneGroupOptions);
        $phoneGroupChoice = $this->choice('Pick one of the following options', $phoneGroupChoices);
        $phoneGroup = array_search($phoneGroupChoice, $phoneGroupOptions);
        dd($phoneGroup);

        return 0;
    }
}
