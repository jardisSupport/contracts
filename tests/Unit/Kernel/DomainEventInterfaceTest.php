<?php

declare(strict_types=1);

namespace JardisSupport\Contract\Tests\Unit\Kernel;

use DateTimeImmutable;
use JardisSupport\Contract\Kernel\DomainEventInterface;
use JardisSupport\Contract\Tests\Unit\ContractShape;
use PHPUnit\Framework\TestCase;

final class DomainEventInterfaceTest extends TestCase
{
    public function testDeclaresExactlyNameIdOccurredAtAndPayload(): void
    {
        ContractShape::assertMethods(DomainEventInterface::class, [
            'eventName' => '(): string',
            'eventId' => '(): string',
            'occurredAt' => '(): ' . DateTimeImmutable::class,
            'payload' => '(): array',
        ], true);
    }

    public function testAnImplementorAnswersTheStandardFieldsApartFromThePayload(): void
    {
        $at = new DateTimeImmutable('2026-12-01T10:00:00+00:00');
        $event = new class ($at) implements DomainEventInterface {
            public function __construct(private readonly DateTimeImmutable $at)
            {
            }

            public function eventName(): string
            {
                return 'order.placed';
            }

            public function eventId(): string
            {
                return 'e-1';
            }

            public function occurredAt(): DateTimeImmutable
            {
                return $this->at;
            }

            public function payload(): array
            {
                return ['total' => 42];
            }
        };

        self::assertSame('order.placed', $event->eventName());
        self::assertSame('e-1', $event->eventId());
        self::assertSame($at, $event->occurredAt());
        self::assertSame(['total' => 42], $event->payload());
    }
}
