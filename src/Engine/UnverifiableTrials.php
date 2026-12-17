<?php

declare(strict_types=1);

namespace Pront\Engine;

use Pront\ChoiceBuffer\Draw;
use Pront\Shrinker\Outcome;

/** The first unverifiable fresh trial and the number encountered so far. */
final readonly class UnverifiableTrials
{
    /** @param list<Draw> $buffer */
    public function __construct(
        public int $count,
        public int $firstK,
        public array $buffer,
        public Outcome $failure,
    ) {
    }
}
