<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\Alert;
use App\Entity\AlertStatus;
use App\Entity\Category;
use App\Entity\Priority;
use App\Entity\Tenant;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:create-test-alert',
    description: 'Crée un signalement de test pour la démo.',
)]
class CreateTestAlertCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        // Tenant
        $tenant = $this->em->getRepository(Tenant::class)->findOneBy(['slug' => 'yzeure']);
        if (!$tenant instanceof Tenant) {
            $tenant = new Tenant();
            $tenant->setSlug('yzeure');
            $tenant->setName('Yzeure');
            $tenant->setSubdomain('yzeure');
            $tenant->setActive(true);
            $this->em->persist($tenant);
        }

        // Catégorie
        $category = $this->em->getRepository(Category::class)->findOneBy([]) ?? null;
        if (!$category instanceof Category) {
            $category = new Category();
            $category->setLabel('Voirie');
            $category->setIcon('road');
            $category->setColor('#2563EB');
            $category->setInstitutionType('default');
            $category->setForceAnonymous(false);
            $category->setSlaDays(3);
            $this->em->persist($category);
        }

        // Priorité
        $priority = $this->em->getRepository(Priority::class)->findOneBy(['level' => 4]);
        if (!$priority instanceof Priority) {
            $priority = new Priority();
            $priority->setLevel(4);
            $priority->setLabel('Haute');
            // pas de setColor ici car ta classe Priority ne l'a pas
            $this->em->persist($priority);
        }

        // Alert
        $alert = new Alert();
        $alert->setTitle('Trou sur la chaussée (test)');
        $alert->setDescription('Signalement de test créé depuis la console.');
        $alert->setLat(46.566);
        $alert->setLng(3.332);
        $alert->setAddress('Yzeure centre');
        $alert->setTenant($tenant);
        $alert->setCategory($category);
        $alert->setPriority($priority);
        $alert->setStatus(AlertStatus::Pending);
        $alert->setOnline(true);
        $alert->setImages([]);
        $alert->setVocaux([]);
        $alert->setSlaBreached(false);
        $alert->setSlaDueAt(null);

        $this->em->persist($alert);
        $this->em->flush();

        $output->writeln('Alerte de test créée avec ID: '.$alert->getId());

        return Command::SUCCESS;
    }
}
