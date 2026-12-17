<?php

declare(strict_types=1);

namespace Pront\Generator;

use Pront\ChoiceBuffer\ChoiceBuffer;
use Pront\ChoiceBuffer\Characters;
use Pront\ChoiceBuffer\Draw;
use Pront\ChoiceBuffer\DrawKind;

/**
 * `string` and `non-empty-string`: the selector, then a uniform string of a drawn length in
 * characters (code points), even when an edge is selected. Each character is encoded as UTF-8, so the
 * uniform draw is always valid UTF-8 (ADR-0007 section 1). With no stated maximum the length is at
 * most `ChoiceBuffer::DEFAULT_MAX_LENGTH` characters; the edge strings are not bound by that
 * default, which only shapes the uniform draw.
 */
final readonly class StringGenerator implements Generator
{
    /** @var list<string> */
    private array $edges;

    private int $minLength;

    /**
     * @param bool $arrayKey the string is an array key: the edge `"0"` is omitted (ADR-0007 section 1)
     */
    public function __construct(
        bool $nonEmpty,
        bool $arrayKey,
        private float $edgeRatio,
    ) {
        $this->edges = EdgeValues::strings($nonEmpty, $arrayKey);
        $this->minLength = $nonEmpty ? 1 : 0;
    }

    public function generate(ChoiceBuffer $buffer): string
    {
        $index = count($buffer->consumed());
        $edge = $buffer->drawSelector(count($this->edges), $this->edgeRatio);
        $value = $edge === null ? null : $this->edges[$edge];
        $points = $value === null ? null : self::points($value);
        if ($points !== null && count($points) > max(ChoiceBuffer::DEFAULT_MAX_LENGTH, $this->minLength)) {
            $points = null;
        }
        $length = $buffer->drawLength($this->minLength, preferred: $points === null ? null : count($points));
        $string = '';
        for ($i = 0; $i < $length; $i++) {
            $string .= Utf8::encode($buffer->drawCharacter($points[$i] ?? null));
        }
        if ($edge !== null && $points !== null) {
            $draws = [new Draw(DrawKind::Length, [count($points) - $this->minLength])];
            foreach ($points as $point) {
                $draws[] = new Draw(DrawKind::Character, [Characters::positionOf($point)]);
            }
            $buffer->recordEdgeEncoding($index, 1 + $length, $draws);
        }

        return $value ?? $string;
    }

    /** @return list<int>|null */
    private static function points(string $text): ?array
    {
        if (!preg_match('//u', $text)) {
            return null;
        }
        preg_match_all('/./us', $text, $matches);
        $points = [];
        foreach ($matches[0] as $char) {
            $bytes = array_values(unpack('C*', $char));
            $first = $bytes[0];
            $point = match (count($bytes)) { 1 => $first, 2 => $first & 0x1f, 3 => $first & 0x0f, 4 => $first & 0x07 };
            foreach (array_slice($bytes, 1) as $byte) {
                $point = ($point << 6) | ($byte & 0x3f);
            }
            $points[] = $point;
        }

        return $points;
    }
}
