<?php

declare(strict_types=1);

namespace Innis\Nostr\Core\Tests\Fake;

use Innis\Nostr\Core\Application\Port\RandomBytesGeneratorInterface;
use Override;
use RuntimeException;

final class QueuedRandomBytesGenerator implements RandomBytesGeneratorInterface
{
    /**
     * @param list<string> $bytesInCallOrder
     */
    public function __construct(private array $bytesInCallOrder)
    {
    }

    public static function withBytes(string ...$entries): self
    {
        return new self(array_values($entries));
    }

    #[Override]
    public function bytes(int $length): string
    {
        if ([] === $this->bytesInCallOrder) {
            throw new RuntimeException(sprintf('QueuedRandomBytesGenerator exhausted on bytes(%d) call', $length));
        }

        $next = array_shift($this->bytesInCallOrder);

        if (strlen($next) !== $length) {
            throw new RuntimeException(sprintf('QueuedRandomBytesGenerator: expected %d bytes for next call, queued entry has %d', $length, strlen($next)));
        }

        return $next;
    }
}
