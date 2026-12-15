<?php

declare(strict_types=1);

namespace Basecom\FixturePlugin\Tests\Unit\_fixtures;

use Basecom\FixturePlugin\Fixture;
use Basecom\FixturePlugin\FixtureHelper;

/**
 * Base class for all fixtures used in the unit tests. It records every executed fixture
 * in a static log, so tests can assert on which fixtures ran and in what order.
 */
abstract class RecordingFixture extends Fixture
{
    /** @var list<class-string<Fixture>> */
    public static array $executed = [];

    public static function reset(): void
    {
        self::$executed = [];
    }

    public function load(): void
    {
        self::$executed[] = static::class;
    }

    public function getHelper(): FixtureHelper
    {
        return $this->helper;
    }
}
