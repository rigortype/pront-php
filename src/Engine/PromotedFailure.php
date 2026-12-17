<?php

declare(strict_types=1);

namespace Pront\Engine;

use Pront\ChoiceBuffer\Draw;
use Pront\Shrinker\Outcome;

/** Internal control flow: stop shrinking an unverifiable trial at the first real failure. */
final class PromotedFailure extends \RuntimeException
{
    /** @param list<Draw> $buffer */
    public function __construct(public readonly array $buffer, public readonly Outcome $failure)
    {
        parent::__construct();
    }
}
