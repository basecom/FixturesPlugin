<?php

declare(strict_types=1);

namespace Basecom\FixturePlugin\Tests\Unit\_fixtures;

class TopFixture extends RecordingFixture
{
    public function priority(): int
    {
        return 500;
    }

    public function groups(): array
    {
        return ['CHAIN'];
    }

    public function dependsOn(): array
    {
        return [MiddleFixture::class];
    }
}
