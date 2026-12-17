<?php

declare(strict_types=1);

namespace Pront\Engine;

/**
 * The verdict on one verified target.
 */
enum TargetStatus
{
    /** Every requested iteration passed. */
    case Passed;

    /** A counterexample was found with no non-reproducing shrink replay, and every flaky re-run reproduced it. */
    case Failed;

    /** The shrink replay or a flaky re-run did not reproduce the counterexample (ADR-0011 section 1). */
    case Flaky;

    /** The discard threshold was exceeded: a generator-configuration error, never a silent stop (ADR-0010 section 5). */
    case TooManyDiscards;
}
