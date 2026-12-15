<?php

declare(strict_types=1);

namespace Basecom\FixturePlugin\Tests\Unit\_fixtures;

class HighPriorityFixture extends RecordingFixture
{
    public function priority(): int
    {
        return 100;
    }

    public function groups(): array
    {
        return ['priority'];
    }

    public function dependsOn(): array
    {
        return [];
    }
}
