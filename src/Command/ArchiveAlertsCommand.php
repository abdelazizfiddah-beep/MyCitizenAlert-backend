<?php

declare(strict_types=1);

namespace App\Command;

use App\Repository\AlertRepository;
use App\Service\AlertService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:alerts:archive', description: 'Archive les alertes résolues depuis plus de 5 ans.')]
final class ArchiveAlertsCommand extends Command
{
    public function __construct(
        private readonly AlertRepository $alertRepository,
        private readonly AlertService $alertService,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $before = new \DateTimeImmutable('-5 years');
        $alerts = $this->alertRepository->findToArchive($before);

        foreach ($alerts as $alert) {
            $this->alertService->archive($alert);
        }

        $io->success(sprintf('%d alerte(s) archivée(s).', count($alerts)));

        return Command::SUCCESS;
    }
}
