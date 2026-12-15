<?php

declare(strict_types=1);

namespace Basecom\FixturePlugin\Tests\Unit\_fixtures;

class BaseFixture extends RecordingFixture
{
    public function priority(): int
    {
        return 0;
    }

    public function groups(): array
    {
        return ['Chain', 'other'];
    }

    public function dependsOn(): array
    {
        return [];
    }
}
