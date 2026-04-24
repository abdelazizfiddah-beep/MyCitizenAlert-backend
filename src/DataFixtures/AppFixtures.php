<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Institution;
use App\Entity\Priority;
use App\Entity\Tenant;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $hasher,
    ) {}

    public function load(ObjectManager $manager): void
    {
        $tenant = new Tenant();
        $tenant->setSlug('mairie-demo');
        $tenant->setName('Mairie Demo');
        $tenant->setSubdomain('mairie-demo');
        $manager->persist($tenant);

        $priorities = [
            [1, 'Tres basse', '#6B7280', 30],
            [2, 'Basse',      '#3B82F6', 14],
            [3, 'Normale',    '#F59E0B',  7],
            [4, 'Haute',      '#EF4444',  3],
            [5, 'Urgente',    '#DC2626',  1],
        ];

        foreach ($priorities as [$level, $label, $color, $sla]) {
            $p = new Priority();
            $p->setLevel($level);
            $p->setLabel($label);
            $p->setColor($color);
            $p->setSlaDays($sla);
            $manager->persist($p);
        }

        $categories = [
            ['Voirie',            'road',            '#6B7280', null,      false,  7],
            ['Eclairage public',  'lightbulb',       '#F59E0B', 'EDF',     false,  3],
            ['Dechets',           'trash',           '#10B981', null,      false,  5],
            ['Eau / Assainissement', 'water',        '#3B82F6', 'SPANC',   false,  3],
            ['Securite',          'shield',          '#EF4444', 'Police',  false,  1],
            ['Violence',          'alert-triangle',  '#DC2626', 'Police',  true,   1],
            ['Incendie',          'flame',           '#DC2626', 'Pompiers',false,  1],
            ['Accident',          'car-crash',       '#DC2626', 'SAMU',    false,  1],
            ['Nuisance sonore',   'volume-x',        '#8B5CF6', null,      false,  5],
            ['Stationnement',     'parking',         '#6B7280', 'Police',  false,  7],
            ['Espace vert',       'tree',            '#10B981', null,      false, 14],
            ['Batiment',          'building',        '#6B7280', null,      false, 10],
            ['Reseau electrique', 'zap',             '#F59E0B', 'ENEDIS',  false,  2],
            ['Inondation',        'droplets',        '#3B82F6', 'DDT',     false,  1],
            ['Animaux errants',   'paw',             '#8B5CF6', null,      false,  5],
            ['Signalisation',     'sign',            '#6B7280', null,      false,  7],
            ['Proprete',          'sparkles',        '#10B981', null,      false,  5],
            ['Infrastructure',    'wrench',          '#6B7280', null,      false, 10],
            ['Nuisance visuelle', 'eye-off',         '#8B5CF6', null,      false, 14],
            ['Autre',             'more-horizontal', '#6B7280', null,      false, 14],
        ];

        foreach ($categories as [$label, $icon, $color, $inst, $anon, $sla]) {
            $c = new Category();
            $c->setLabel($label);
            $c->setIcon($icon);
            $c->setColor($color);
            $c->setInstitutionType($inst);
            $c->setForceAnonymous($anon);
            $c->setSlaDays($sla);
            $manager->persist($c);
        }

        $institution = new Institution();
        $institution->setName('Mairie Demo');
        $institution->setType('Mairie');
        $institution->setTenant($tenant);
        $institution->setEmail('contact@mairie-demo.fr');
        $institution->setPhone('0123456789');
        $manager->persist($institution);

        $superadmin = new User();
        $superadmin->setEmail('admin@mycityzenalert.fr');
        $superadmin->setDisplayName('Super Administrateur');
        $superadmin->setRoles([User::ROLE_SUPERADMIN]);
        $superadmin->setTenant($tenant);
        $superadmin->setConsentGiven(true);
        $superadmin->setConsentAt(new \DateTimeImmutable());
        $superadmin->setPassword($this->hasher->hashPassword($superadmin, 'Admin1234!'));
        $manager->persist($superadmin);

        $agent = new User();
        $agent->setEmail('agent@mairie-demo.fr');
        $agent->setDisplayName('Agent Mairie');
        $agent->setRoles([User::ROLE_INSTITUTION]);
        $agent->setTenant($tenant);
        $agent->setConsentGiven(true);
        $agent->setConsentAt(new \DateTimeImmutable());
        $agent->setPassword($this->hasher->hashPassword($agent, 'Agent1234!'));
        $manager->persist($agent);

        $citoyen = new User();
        $citoyen->setEmail('citoyen@demo.fr');
        $citoyen->setDisplayName('Jean Dupont');
        $citoyen->setRoles([User::ROLE_USER]);
        $citoyen->setTenant($tenant);
        $citoyen->setConsentGiven(true);
        $citoyen->setConsentAt(new \DateTimeImmutable());
        $citoyen->setPassword($this->hasher->hashPassword($citoyen, 'Citoyen1234!'));
        $manager->persist($citoyen);

        $manager->flush();
    }
}
