<?php

declare(strict_types=1);

namespace AlexandreBulete\DddContactBundle\Tests\Unit\Domain;

use AlexandreBulete\DddContactBundle\Domain\Model\ContactSettings;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ContactSettingsTest extends TestCase
{
    #[Test]
    public function messages_are_kept_for_good_until_a_retention_is_set(): void
    {
        $settings = ContactSettings::defaults();
        $now = new \DateTimeImmutable('2026-12-11 04:00:00');
        self::assertNull($settings->retainedSince($now));

        $settings->keepMessagesFor(36, $now);
        self::assertEquals(new \DateTimeImmutable('2023-12-11 04:00:00'), $settings->retainedSince($now));
        self::assertCount(1, $settings->releaseEvents());

        $settings->keepMessagesFor(36, $now);
        self::assertSame([], $settings->releaseEvents());
    }

    #[Test]
    public function a_retention_is_one_month_to_ten_years(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        ContactSettings::defaults()->keepMessagesFor(0, new \DateTimeImmutable());
    }
}
