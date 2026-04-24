<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\AlertAudit;
use App\Entity\AlertStatus;
use App\Repository\AlertRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:sla:escalade', description: 'Escalade les alertes dont le SLA est dépassé.')]
final class SlaEscaladeCommand extends Command
{
    public function __construct(
        private readonly AlertRepository $alertRepository,
        private readonly EntityManagerInterface $em,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $now = new \DateTimeImmutable();
        $alerts = $this->alertRepository->findSlaBreached($now);

        foreach ($alerts as $alert) {
            $alert->setStatus(AlertStatus::Escalated);
            $alert->setUpdatedAt($now);

            $audit = new AlertAudit();
            $audit->setAlert($alert);
            $audit->setAction('sla_escalated');
            $audit->setPayload(['slaDueAt' => $alert->getSlaDueAt()?->format(\DateTimeInterface::ATOM)]);
            $this->em->persist($audit);
        }

        $this->em->flush();

        $io->success(sprintf('%d alerte(s) escaladée(s).', count($alerts)));

        return Command::SUCCESS;
    }
}
