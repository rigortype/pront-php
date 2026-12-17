<?php

declare(strict_types=1);

namespace Pront\Generator;

use Pront\ChoiceBuffer\ChoiceBuffer;
use Pront\ChoiceBuffer\Draw;
use Pront\ChoiceBuffer\DrawKind;

/**
 * `bool`: both values are edge values (ADR-0007 section 1), so the selector comes first like for
 * every other value with edges.
 */
final readonly class BoolGenerator implements Generator
{
    private const array EDGES = [false, true];

    public function __construct(
        private float $edgeRatio,
    ) {
    }

    public function generate(ChoiceBuffer $buffer): bool
    {
        $index = count($buffer->consumed());
        $edge = $buffer->drawSelector(count(self::EDGES), $this->edgeRatio);
        $value = $edge === null ? null : self::EDGES[$edge];
        $uniform = $buffer->drawBool($value);
        if ($edge !== null) {
            $buffer->recordEdgeEncoding($index, 1, [new Draw(DrawKind::Bool, [(int) $value])]);
        }

        return $value ?? $uniform;
    }
}
