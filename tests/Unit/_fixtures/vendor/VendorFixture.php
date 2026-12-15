<?php

declare(strict_types=1);

namespace Basecom\FixturePlugin\Tests\Unit\_fixtures\vendor;

use Basecom\FixturePlugin\Tests\Unit\_fixtures\RecordingFixture;

/**
 * This fixture lives in a directory called "vendor", so the FixtureLoader treats it
 * like a fixture shipped by a third party composer package.
 */
class VendorFixture extends RecordingFixture
{
    public function groups(): array
    {
        return ['simple'];
    }
}
