<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Alert;
use App\Entity\AlertStatus;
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
        // TENANT
        $tenant = new Tenant();
        $tenant->setSlug('mairie-demo');
        $tenant->setName('Mairie Demo');
        $tenant->setSubdomain('mairie-demo');
        $manager->persist($tenant);

        // PRIORITÉS
        $prioritiesData = [
            [1, 'Très basse'], [2, 'Basse'], [3, 'Normale'], [4, 'Haute'], [5, 'Urgente'],
        ];
        $priorities = [];
        foreach ($prioritiesData as [$level, $label]) {
            $p = new Priority();
            $p->setLevel($level);
            $p->setLabel($label);
            $manager->persist($p);
            $priorities[$level] = $p;
        }

        // CATÉGORIES
        $categoriesData = [
            ['Voirie',               'road',            '#6B7280', null,        false,  7],
            ['Eclairage public',     'lightbulb',       '#F59E0B', 'EDF',       false,  3],
            ['Déchets',              'trash',           '#10B981', null,        false,  5],
            ['Eau / Assainissement', 'water',           '#3B82F6', 'SPANC',     false,  3],
            ['Sécurité',             'shield',          '#EF4444', 'Police',    false,  1],
            ['Violence',             'alert-triangle',  '#DC2626', 'Police',    true,   1],
            ['Incendie',             'flame',           '#DC2626', 'Pompiers',  false,  1],
            ['Accident',             'car-crash',       '#DC2626', 'SAMU',      false,  1],
            ['Nuisance sonore',      'volume-x',        '#8B5CF6', null,        false,  5],
            ['Stationnement',        'parking',         '#6B7280', 'Police',    false,  7],
            ['Espace vert',          'tree',            '#10B981', null,        false, 14],
            ['Bâtiment',             'building',        '#6B7280', null,        false, 10],
            ['Réseau électrique',    'zap',             '#F59E0B', 'ENEDIS',    false,  2],
            ['Inondation',           'droplets',        '#3B82F6', 'DDT',       false,  1],
            ['Animaux errants',      'paw',             '#8B5CF6', null,        false,  5],
            ['Signalisation',        'sign',            '#6B7280', null,        false,  7],
            ['Propreté',             'sparkles',        '#10B981', null,        false,  5],
            ['Violence familiale',   'heart-crack',     '#DC2626', 'Police',    true,   1],
            ['Maltraitance',         'shield-alert',    '#DC2626', 'Gendarmerie', true, 1],
            ['Autre',                'more-horizontal', '#6B7280', null,        false, 14],
        ];

        $categories = [];
        foreach ($categoriesData as [$label, $icon, $color, $inst, $anon, $sla]) {
            $c = new Category();
            $c->setLabel($label);
            $c->setIcon($icon);
            $c->setColor($color);
            $c->setInstitutionType($inst);
            $c->setForceAnonymous($anon);
            $c->setSlaDays($sla);
            $manager->persist($c);
            $categories[$label] = $c;
        }

        // INSTITUTIONS
        $institutionsData = [
            ['Mairie de Moulins',        'Mairie',       '04 70 48 50 00', 'contact@mairie-moulins.fr'],
            ['Police Nationale Moulins', 'Police',       '04 70 48 17 00', 'police.moulins@interieur.fr'],
            ['Gendarmerie Moulins',      'Gendarmerie',  '04 70 34 17 00', 'gendarmerie@moulins.fr'],
            ['SDIS 03 Pompiers',         'SDIS',         '04 70 48 18 00', 'sdis03@allier.fr'],
            ['SAMU 03',                  'SAMU',         '15',             'samu03@chu-moulins.fr'],
            ['ENEDIS Allier',            'ENEDIS',       '09 70 83 19 70', 'enedis.allier@enedis.fr'],
            ['Croix-Rouge Moulins',      'Croix-Rouge',  '04 70 44 10 00', 'croixrouge.moulins@croix-rouge.fr'],
            ['Protection Civile 03',     'Protection Civile', '04 70 44 20 00', 'pc03@protection-civile.fr'],
        ];

        foreach ($institutionsData as [$name, $type, $phone, $email]) {
            $inst = new Institution();
            $inst->setName($name);
            $inst->setType($type);
            $inst->setPhone($phone);
            $inst->setEmail($email);
            $inst->setTenant($tenant);
            $manager->persist($inst);
        }

        // USERS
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

        // ALERTES DE DÉMO
        $alertesData = [
            ['Nid de poule dangereux rue de Paris',     $categories['Voirie'],        $priorities[3], AlertStatus::Pending,    46.5657, 3.3328, 'Gros nid de poule qui endommage les véhicules'],
            ['Lampadaire en panne place de l\'Allier',  $categories['Eclairage public'], $priorities[2], AlertStatus::InProgress, 46.5640, 3.3310, 'Lampadaire éteint depuis 3 jours, zone sombre'],
            ['Dépôt sauvage avenue de Chartres',        $categories['Déchets'],       $priorities[2], AlertStatus::Pending,    46.5670, 3.3350, 'Dépôt de meubles et électroménager'],
            ['Fuite d\'eau rue Gambetta',               $categories['Eau / Assainissement'], $priorities[4], AlertStatus::Assigned, 46.5680, 3.3290, 'Fuite importante sur canalisation principale'],
            ['Individu suspect rôdant rue Victor Hugo', $categories['Sécurité'],      $priorities[4], AlertStatus::Pending,    46.5650, 3.3370, 'Individu suspect observé plusieurs fois'],
            ['Incendie poubelles boulevard Carnot',     $categories['Incendie'],      $priorities[5], AlertStatus::Resolved,   46.5630, 3.3300, 'Poubelles incendiées, intervention pompiers'],
            ['Accident voiture rue du Commerce',        $categories['Accident'],      $priorities[5], AlertStatus::Resolved,   46.5660, 3.3340, 'Accident impliquant 2 véhicules'],
            ['Musique trop forte rue des Jardins',      $categories['Nuisance sonore'], $priorities[2], AlertStatus::Pending,  46.5690, 3.3360, 'Nuisances sonores répétées après 22h'],
            ['Arbre dangereux parc de la Madeleine',   $categories['Espace vert'],   $priorities[3], AlertStatus::InProgress, 46.5645, 3.3320, 'Arbre penché menaçant de tomber'],
            ['Graffitis sur école maternelle',         $categories['Bâtiment'],      $priorities[2], AlertStatus::Pending,    46.5675, 3.3355, 'Tags et graffitis sur la façade de l\'école'],
        ];

        foreach ($alertesData as [$title, $cat, $prio, $status, $lat, $lng, $desc]) {
            $alert = new Alert();
            $alert->setTitle($title);
            $alert->setLat($lat);
            $alert->setLng($lng);
            $alert->setDescription($desc);
            $alert->setCategory($cat);
            $alert->setPriority($prio);
            $alert->setStatus($status);
            $alert->setTenant($tenant);
            $alert->setReporter($citoyen);
            $alert->setDangerLevel(3);
            $manager->persist($alert);
        }

        $manager->flush();
    }
}
