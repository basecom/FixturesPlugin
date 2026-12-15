<?php

declare(strict_types=1);

namespace Basecom\FixturePlugin\Tests\Unit\_fixtures;

class OutOfGroupDependencyFixture extends RecordingFixture
{
    public function priority(): int
    {
        return 0;
    }

    public function groups(): array
    {
        return ['broken-group'];
    }

    public function dependsOn(): array
    {
        return [BaseFixture::class];
    }
}
