<?php

declare(strict_types=1);

namespace JardisSupport\Contract\Kernel;

use DateTimeImmutable;

/**
 * An event a domain announces to the outside, in a form a transport can serialize.
 *
 * A package that produces events and a package that carries them somewhere else meet here without
 * knowing each other: the producer hands over objects of this shape, the transport reads the three
 * standard fields (name, id, point in time) and the business fields from the interface alone and
 * turns them into whatever its medium needs. The interface says nothing about who produced the event
 * or where it travels.
 *
 * The three standard fields have their own accessors; {@see payload()} carries only the business
 * fields and never repeats them, so a transport can put all four side by side without a clash.
 *
 * A separate interface beside {@see DomainResponseInterface::getEvents()} on purpose: that method
 * hands out plain objects, and narrowing its type would break every implementor of a published
 * interface.
 */
interface DomainEventInterface
{
    /**
     * The stable business name of the event, the same for every occurrence of the same kind.
     */
    public function eventName(): string;

    /**
     * The identifier of this one occurrence, unique across all occurrences.
     */
    public function eventId(): string;

    /**
     * The point in time the event occurred.
     */
    public function occurredAt(): DateTimeImmutable;

    /**
     * The business fields of the event, without name, id and point in time.
     *
     * @return array<string, mixed>
     */
    public function payload(): array;
}
