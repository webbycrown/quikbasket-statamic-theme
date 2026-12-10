<?php

namespace App\Console\Commands;

use App\Support\QuikbasketIndustry;
use Illuminate\Console\Command;

class SetupIndustryCommand extends Command
{
    protected $signature = 'quikbasket:setup {industry : fashion|menswear|womenswear|kids|streetwear|jewellery|beauty|accessories|homeware} {--force : Apply without asking}';

    protected $description = 'Apply a Quikbasket catalogue demo pack (content files only; images are never overwritten).';

    public function handle(): int
    {
        $industry = strtolower((string) $this->argument('industry'));
        if (! in_array($industry, QuikbasketIndustry::SLUGS, true)) {
            $this->error('Catalogue must be one of: '.implode(', ', QuikbasketIndustry::SLUGS));

            return self::FAILURE;
        }

        $this->line("The {$industry} demo pack makes these changes:");
        foreach (QuikbasketIndustry::summary($industry) as $line) {
            $this->line('  - '.$line);
        }
        $this->line('Edits you made to those entries, terms, pages and fields are lost. Run quikbasket:setup fashion to return to the shipped site.');

        if (! $this->option('force') && ! $this->confirm('Continue?', false)) {
            $this->warn('Cancelled. Nothing was changed.');

            return self::FAILURE;
        }

        if (! QuikbasketIndustry::apply($industry)) {
            $this->error('Could not apply the '.$industry.' demo pack.');

            return self::FAILURE;
        }

        $this->info("Quikbasket catalogue set to {$industry}.");

        return self::SUCCESS;
    }
}
