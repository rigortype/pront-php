<?php

declare(strict_types=1);

namespace Pront\Generator;

use Pront\ChoiceBuffer\ChoiceBuffer;

/**
 * `array<K, V>`: a length as for a list, then that many key/value pairs, each key generated before
 * its value. A key that repeats an earlier one overwrites it, as an assignment does, so the array
 * may be shorter than the drawn length.
 *
 * If PHP would convert a string key to an int outside the admitted key type, replace its first
 * character with `a`. This preserves length and leaves every non-converting string unchanged
 * (ADR-0007 section 1); an admitted int key is kept as PHP stores it.
 */
final readonly class ArrayGenerator implements Generator
{
    private Lengths $lengths;

    /**
     * @param \Closure(int): bool $keyAdmitsInt whether the key type admits an int key
     */
    public function __construct(
        private Generator $key,
        private \Closure $keyAdmitsInt,
        private Generator $value,
        float $edgeRatio,
    ) {
        $this->lengths = new Lengths(0, $edgeRatio);
    }

    /**
     * @return array<int|string, mixed>
     */
    public function generate(ChoiceBuffer $buffer): array
    {
        $length = $this->lengths->draw($buffer);
        $array = [];
        for ($i = 0; $i < $length; $i++) {
            $key = $this->key->generate($buffer);
            if (!is_int($key) && !is_string($key)) {
                throw new \LogicException('An array key generator produced ' . get_debug_type($key));
            }
            $stored = array_key_first([$key => true]);
            if ($stored !== $key && !($this->keyAdmitsInt)($stored)) {
                $key = 'a' . substr($key, 1);
            }
            $array[$key] = $this->value->generate($buffer);
        }

        return $array;
    }
}
