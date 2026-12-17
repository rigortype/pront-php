<?php

declare(strict_types=1);

namespace Pront\Generator;

use Pront\ChoiceBuffer\ChoiceBuffer;
use Pront\ChoiceBuffer\Draw;
use Pront\ChoiceBuffer\DrawKind;
use Pront\ChoiceBuffer\IntOrder;

/**
 * `int<min, max>`: the selector followed by a uniform draw, including when the selector picks an edge.
 */
final readonly class IntGenerator implements Generator
{
    /** @var list<int> */
    private array $edges;

    public function __construct(
        private int $min,
        private int $max,
        private float $edgeRatio,
    ) {
        $this->edges = EdgeValues::ints($min, $max);
    }

    public function generate(ChoiceBuffer $buffer): int
    {
        $index = count($buffer->consumed());
        $edge = $buffer->drawSelector(count($this->edges), $this->edgeRatio);
        $value = $edge === null ? null : $this->edges[$edge];
        $uniform = $buffer->drawInt($this->min, $this->max, $value);
        if ($edge !== null) {
            $buffer->recordEdgeEncoding($index, 1, [new Draw(DrawKind::Int, IntOrder::encode($value, $this->min, $this->max))]);
        }

        return $value ?? $uniform;
    }
}
