<?php

namespace App\Command;

use App\Logger\RequestLogger;
use App\Repository\RatePairRepository;
use App\Service\RateExecutor;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:rates:fetch',
    description: 'Fetch rates for providers',
)]
class FetchRatesCommand extends Command
{
    public function __construct(
        private readonly RatePairRepository $ratePairRepo,
        private readonly RateExecutor $rateExecutor,
        private readonly LoggerInterface $ratesLogger,
        private readonly RequestLogger $requestLogger,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('provider', InputArgument::REQUIRED, 'Provider code');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $providerArg = strtolower((string)$input->getArgument('provider'));
        $this->fetchForProvider($providerArg, $output);

        return Command::SUCCESS;
    }

    private function fetchForProvider(string $provider, OutputInterface $output): void
    {
        $pairs = $this->ratePairRepo->findActiveByProvider($provider);

        if (empty($pairs)) {
            $this->ratesLogger->info("No rates available for {$provider}.");
            return;
        }

        $this->ratesLogger->info("Fetching rates for provider  {$provider}...");

        try {
            $this->rateExecutor->execute($provider, $pairs);
            $this->ratesLogger->info('Rates fetched.');
        } catch (\Throwable $e) {
            $this->ratesLogger->error('Rates error: ' . $e->getMessage());
        } finally {
            $this->requestLogger->save();
        }
    }
}
