<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Entity\Review;
use PHPUnit\Framework\TestCase;

class ReviewEntityTest extends TestCase
{
    public function testSettersAndGetters(): void
    {
        $review = new Review();
        $review->setCompanyName('Acme Kft.');
        $review->setRating(4);
        $review->setReviewText('Kiváló kiszolgálás, ajánlom mindenkinek!');
        $review->setAuthorEmail('test@example.com');

        $this->assertSame('Acme Kft.', $review->getCompanyName());
        $this->assertSame(4, $review->getRating());
        $this->assertSame('Kiváló kiszolgálás, ajánlom mindenkinek!', $review->getReviewText());
        $this->assertSame('test@example.com', $review->getAuthorEmail());
        $this->assertNull($review->getId());
    }

    public function testInitTimestampsSetsCreatedAtAndUpdatedAt(): void
    {
        $review = new Review();

        $this->assertNull($review->getCreatedAt());
        $this->assertNull($review->getUpdatedAt());

        $before = new \DateTimeImmutable();
        $review->initTimestamps();
        $after = new \DateTimeImmutable();

        $this->assertInstanceOf(\DateTimeImmutable::class, $review->getCreatedAt());
        $this->assertInstanceOf(\DateTimeImmutable::class, $review->getUpdatedAt());
        $this->assertGreaterThanOrEqual($before, $review->getCreatedAt());
        $this->assertLessThanOrEqual($after, $review->getCreatedAt());
        $this->assertEquals($review->getCreatedAt(), $review->getUpdatedAt());
    }

    public function testUpdateTimestampChangesUpdatedAt(): void
    {
        $review = new Review();
        $review->initTimestamps();

        // Manually push createdAt into the past so updatedAt must differ
        $past = new \DateTimeImmutable('-1 second');
        $reflection = new \ReflectionClass($review);
        $prop = $reflection->getProperty('createdAt');
        $prop->setAccessible(true);
        $prop->setValue($review, $past);
        $prop2 = $reflection->getProperty('updatedAt');
        $prop2->setAccessible(true);
        $prop2->setValue($review, $past);

        $review->updateTimestamp();

        $this->assertGreaterThan($past, $review->getUpdatedAt());
        $this->assertEquals($past, $review->getCreatedAt());
    }

    public function testFluentSetterReturnsSelf(): void
    {
        $review = new Review();

        $this->assertSame($review, $review->setCompanyName('X'));
        $this->assertSame($review, $review->setRating(5));
        $this->assertSame($review, $review->setReviewText('ok'));
        $this->assertSame($review, $review->setAuthorEmail('x@y.com'));
    }
}
