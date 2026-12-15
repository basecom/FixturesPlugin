<?php

declare(strict_types=1);

namespace Basecom\FixturePlugin\Tests\Unit;

use Basecom\FixturePlugin\Fixture;
use Basecom\FixturePlugin\FixtureHelper;
use Basecom\FixturePlugin\FixtureLoader;
use Basecom\FixturePlugin\FixtureOption;
use Basecom\FixturePlugin\Tests\Unit\_fixtures\BaseFixture;
use Basecom\FixturePlugin\Tests\Unit\_fixtures\CircularAFixture;
use Basecom\FixturePlugin\Tests\Unit\_fixtures\CircularBFixture;
use Basecom\FixturePlugin\Tests\Unit\_fixtures\HighPriorityFixture;
use Basecom\FixturePlugin\Tests\Unit\_fixtures\LowPriorityFixture;
use Basecom\FixturePlugin\Tests\Unit\_fixtures\MiddleFixture;
use Basecom\FixturePlugin\Tests\Unit\_fixtures\OutOfGroupDependencyFixture;
use Basecom\FixturePlugin\Tests\Unit\_fixtures\RecordingFixture;
use Basecom\FixturePlugin\Tests\Unit\_fixtures\SimpleFixture;
use Basecom\FixturePlugin\Tests\Unit\_fixtures\TopFixture;
use Basecom\FixturePlugin\Tests\Unit\_fixtures\vendor\VendorFixture;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversClass(FixtureLoader::class)]
final class FixtureLoaderTest extends TestCase
{
    private FixtureHelper $helper;

    protected function setUp(): void
    {
        RecordingFixture::reset();

        $this->helper = self::createStub(FixtureHelper::class);
    }

    public function testReturnsTrueWhenNoFixturesAreRegistered(): void
    {
        self::assertTrue($this->createLoader()->run(new FixtureOption()));
        self::assertSame([], RecordingFixture::$executed);
    }

    public function testRunsAllFixturesAndInjectsTheHelper(): void
    {
        $simple = new SimpleFixture();
        $loader = $this->createLoader($simple, new HighPriorityFixture());

        self::assertTrue($loader->run(new FixtureOption()));
        self::assertEqualsCanonicalizing([SimpleFixture::class, HighPriorityFixture::class], RecordingFixture::$executed);
        self::assertSame($this->helper, $simple->getHelper());
    }

    public function testDryModeDoesNotExecuteFixtures(): void
    {
        $this->createLoader(new SimpleFixture())->run(new FixtureOption(dryMode: true));

        self::assertSame([], RecordingFixture::$executed);
    }

    public function testFixturesAreSortedByPriorityDescending(): void
    {
        $this->createLoader(new LowPriorityFixture(), new SimpleFixture(), new HighPriorityFixture())
            ->run(new FixtureOption());

        self::assertSame(
            [HighPriorityFixture::class, SimpleFixture::class, LowPriorityFixture::class],
            RecordingFixture::$executed,
        );
    }

    public function testDependenciesRunBeforeDependentFixturesRegardlessOfPriority(): void
    {
        // TopFixture has the highest priority, but depends on Middle, which depends on Base
        $this->createLoader(new TopFixture(), new MiddleFixture(), new BaseFixture())
            ->run(new FixtureOption());

        self::assertSame(
            [BaseFixture::class, MiddleFixture::class, TopFixture::class],
            RecordingFixture::$executed,
        );
    }

    public function testThrowsOnCircularDependencies(): void
    {
        $loader = $this->createLoader(new CircularAFixture(), new CircularBFixture());

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('Circular dependency tree detected');

        $loader->run(new FixtureOption());
    }

    public function testFiltersByGroupCaseInsensitive(): void
    {
        // Groups are defined as "Chain", "chain" and "CHAIN"
        $this->createLoader(new SimpleFixture(), new BaseFixture(), new MiddleFixture(), new TopFixture())
            ->run(new FixtureOption(groupName: 'cHaIn'));

        self::assertSame(
            [BaseFixture::class, MiddleFixture::class, TopFixture::class],
            RecordingFixture::$executed,
        );
    }

    public function testGroupRunFailsWhenADependencyIsNotPartOfTheGroup(): void
    {
        $loader = $this->createLoader(new BaseFixture(), new OutOfGroupDependencyFixture());

        self::assertFalse($loader->run(new FixtureOption(groupName: 'broken-group')));
        self::assertSame([], RecordingFixture::$executed);
    }

    #[DataProvider('provideFiltersByFixtureNameCases')]
    public function testFiltersByFixtureName(string $name): void
    {
        $this->createLoader(new SimpleFixture(), new HighPriorityFixture())
            ->run(new FixtureOption(fixtureNames: [$name]));

        self::assertSame([HighPriorityFixture::class], RecordingFixture::$executed);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function provideFiltersByFixtureNameCases(): iterable
    {
        yield 'short class name' => ['HighPriorityFixture'];
        yield 'fully qualified class name' => [HighPriorityFixture::class];
    }

    public function testSingleFixtureIsRunWithoutItsDependenciesByDefault(): void
    {
        $this->createLoader(new BaseFixture(), new MiddleFixture(), new TopFixture())
            ->run(new FixtureOption(fixtureNames: ['TopFixture']));

        self::assertSame([TopFixture::class], RecordingFixture::$executed);
    }

    public function testWithDependenciesResolvesDependenciesRecursively(): void
    {
        $this->createLoader(new SimpleFixture(), new BaseFixture(), new MiddleFixture(), new TopFixture())
            ->run(new FixtureOption(fixtureNames: ['TopFixture'], withDependencies: true));

        self::assertSame(
            [BaseFixture::class, MiddleFixture::class, TopFixture::class],
            RecordingFixture::$executed,
        );
    }

    public function testVendorFixturesAreOnlyIncludedWhenRequested(): void
    {
        $loader = $this->createLoader(new SimpleFixture(), new VendorFixture());

        $loader->run(new FixtureOption());
        self::assertSame([SimpleFixture::class], RecordingFixture::$executed);

        RecordingFixture::reset();

        $loader->run(new FixtureOption(withVendor: true));
        self::assertEqualsCanonicalizing([SimpleFixture::class, VendorFixture::class], RecordingFixture::$executed);
    }

    private function createLoader(Fixture ...$fixtures): FixtureLoader
    {
        return new FixtureLoader(new \ArrayIterator($fixtures), $this->helper);
    }
}
