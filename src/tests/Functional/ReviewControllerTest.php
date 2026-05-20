<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Entity\Review;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ReviewControllerTest extends WebTestCase
{
    protected static function createKernel(array $options = []): \Symfony\Component\HttpKernel\KernelInterface
    {
        $options['environment'] ??= 'test';
        return parent::createKernel($options);
    }

    protected function setUp(): void
    {
        parent::setUp();

        static::bootKernel();
        /** @var EntityManagerInterface $em */
        $em = static::getContainer()->get('doctrine.orm.entity_manager');
        $schemaTool = new SchemaTool($em);
        $metadata = $em->getMetadataFactory()->getAllMetadata();
        $schemaTool->dropSchema($metadata);
        $schemaTool->createSchema($metadata);
        static::ensureKernelShutdown();
    }

    public function testIndexPageLoads(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('h1');
        $this->assertSelectorTextContains('h1', 'vélemény');
    }

    public function testNewReviewFormIsRendered(): void
    {
        $client = static::createClient();
        $client->request('GET', '/review/new');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('form');
        $this->assertSelectorExists('[name="review[companyName]"]');
        $this->assertSelectorExists('[name="review[authorEmail]"]');
    }

    public function testCompaniesPageLoads(): void
    {
        $client = static::createClient();
        $client->request('GET', '/companies');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('h1');
    }

    public function testSubmitValidReviewAndRedirect(): void
    {
        $client = static::createClient();
        $client->request('GET', '/review/new');

        $client->submitForm('Vélemény beküldése', [
            'review[companyName]'  => 'Teszt Kft.',
            'review[rating]'       => 5,
            'review[reviewText]'   => 'Nagyon elégedett vagyok a szolgáltatással!',
            'review[authorEmail]'  => 'tester@example.com',
        ]);

        $this->assertResponseRedirects('/');
        $client->followRedirect();
        $this->assertSelectorTextContains('.alert-success', 'Köszönjük');
    }

    public function testSubmitInvalidReviewShowsErrors(): void
    {
        $client = static::createClient();
        $client->request('GET', '/review/new');

        $client->submitForm('Vélemény beküldése', [
            'review[companyName]'  => '',
            'review[rating]'       => 9,
            'review[reviewText]'   => '',
            'review[authorEmail]'  => 'not-an-email',
        ]);

        // Symfony returns 422 for failed form submissions (invalid data)
        $this->assertResponseStatusCodeSame(422);
        $this->assertSelectorExists('form');
        $this->assertSelectorExists('ul li'); // validation error messages
    }

    public function testShowPageReturns404ForMissingReview(): void
    {
        $client = static::createClient();
        $client->request('GET', '/review/99999');

        $this->assertResponseStatusCodeSame(404);
    }

    public function testSearchFiltersByCompanyName(): void
    {
        $client = static::createClient();
        $client->request('GET', '/?q=TestCeg');

        $this->assertResponseIsSuccessful();
    }

    public function testShowPageForExistingReview(): void
    {
        // Seed a review directly into the test DB
        static::bootKernel();
        /** @var EntityManagerInterface $em */
        $em = static::getContainer()->get('doctrine.orm.entity_manager');

        $review = new Review();
        $review->setCompanyName('Demo Zrt.');
        $review->setRating(4);
        $review->setReviewText('Kiváló cég, mindenkinek ajánlom.');
        $review->setAuthorEmail('demo@demo.com');
        $review->initTimestamps();
        $em->persist($review);
        $em->flush();
        $id = $review->getId();
        static::ensureKernelShutdown();

        $client = static::createClient();
        $client->request('GET', "/review/{$id}");

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h2', 'Demo Zrt.');
    }
}
