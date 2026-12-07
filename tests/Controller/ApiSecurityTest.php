<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ApiSecurityTest extends WebTestCase
{
    public function testHomePageIsPublic(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
    }

    public function testProductsRequireAuthentication(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/products');

        $this->assertResponseStatusCodeSame(401);
    }

    public function testLoginRejectsMissingCredentials(): void
    {
        $client = static::createClient();
        $client->request(
            'POST',
            '/api/auth/login',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            '{}'
        );

        $this->assertResponseStatusCodeSame(401);
    }
}
