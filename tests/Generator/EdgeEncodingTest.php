<?php

declare(strict_types=1);

namespace Pront\Tests\Generator;

use PHPUnit\Framework\TestCase;
use Pront\ChoiceBuffer\ChoiceBuffer;
use Pront\ChoiceBuffer\DrawKind;
use Pront\ChoiceBuffer\Prng;
use Pront\Generator\GeneratorFactory;
use Pront\Type\BoolType;
use Pront\Type\IntType;
use Pront\Type\StringType;

final class EdgeEncodingTest extends TestCase
{
    public function testFreshEdgesCarryTheirUniformEncodingAndReplayIt(): void
    {
        foreach ([new BoolType(), new IntType(), new StringType()] as $type) {
            $generator = (new GeneratorFactory(1.0))->forType($type);
            for ($k = 1; $k <= 100; $k++) {
                $buffer = ChoiceBuffer::fresh(Prng::forTrial(42, $k));
                $value = $generator->generate($buffer);
                $draws = $buffer->consumed();
                self::assertSame(DrawKind::Selector, $draws[0]->kind);
                self::assertGreaterThan(0, $draws[0]->slots[0]);
                self::assertGreaterThan(1, count($draws));
                self::assertSame($value, $generator->generate(ChoiceBuffer::repairing($draws)));
                $encoding = $buffer->edgeEncodings()[0] ?? null;
                if ($encoding !== null) {
                    self::assertEquals(array_slice($draws, 1), $encoding['draws']);
                    self::assertSame(count($draws) - 1, $encoding['remove']);
                }
            }
        }
    }
}
