<?php

declare(strict_types=1);

namespace Basecom\FixturePlugin\Tests\Unit\_fixtures;

class CircularAFixture extends RecordingFixture
{
    public function priority(): int
    {
        return 0;
    }

    public function groups(): array
    {
        return ['circular'];
    }

    public function dependsOn(): array
    {
        return [CircularBFixture::class];
    }
}
