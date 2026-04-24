<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class AlertControllerTest extends WebTestCase
{
    public function testListAlertsRequiresTenant(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/alerts');

        self::assertResponseStatusCodeSame(400);

        $data = json_decode($client->getResponse()->getContent(), true);
        self::assertArrayHasKey('error', $data);
    }

    public function testListAlertsWithTenantHeader(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/alerts', [], [], [
            'HTTP_X-Tenant' => 'mairie-demo',
        ]);

        self::assertResponseIsSuccessful();
        $data = json_decode($client->getResponse()->getContent(), true);
        self::assertArrayHasKey('data', $data);
        self::assertArrayHasKey('total', $data);
    }
}
