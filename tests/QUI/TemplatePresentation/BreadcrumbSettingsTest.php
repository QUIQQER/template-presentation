<?php

declare(strict_types=1);

namespace QUITests\TemplatePresentation;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use QUI\Interfaces\Projects\Site;
use QUI\Projects\Project;
use QUI\TemplatePresentation\BreadcrumbSettings;

final class BreadcrumbSettingsTest extends TestCase
{
    /** @param list<string> $rules */
    #[DataProvider('rules')]
    public function testVisibility(array $rules, bool $layoutDefault, bool $expected): void
    {
        $path = [];
        foreach ($rules as $index => $rule) {
            $path[] = $this->site($index + 1, $rule);
        }

        $settings = BreadcrumbSettings::resolve(end($path), $path, $layoutDefault, null);
        self::assertSame(['visible' => $expected, 'position' => 'afterMenu'], $settings);
    }

    /** @return iterable<string, array{list<string>, bool, bool}> */
    public static function rules(): iterable
    {
        yield 'layout off' => [[''], false, false];
        yield 'layout on' => [['inherit'], true, true];
        yield 'local override' => [['show'], false, true];
        yield 'local rule is not inherited' => [['show', 'inherit'], false, false];
        yield 'whole branch includes parent' => [['showBranch'], false, true];
        yield 'whole branch includes grandchildren' => [['showBranch', '', ''], false, true];
        yield 'descendants excludes parent' => [['showDescendants'], true, false];
        yield 'descendants includes grandchildren' => [['showDescendants', '', ''], false, true];
        yield 'nearest branch wins' => [['showBranch', 'hideBranch', ''], true, false];
        yield 'local exception inside hidden branch' => [['hideBranch', 'show'], false, true];
        yield 'exception leaves descendants hidden' => [['hideBranch', 'show', ''], true, false];
    }

    public function testLinkedPageUsesPositionOfRequestedBranch(): void
    {
        $Root = $this->site(1, '', 'afterHeader');
        $Branch = $this->site(2, 'showBranch', 'afterMenu');
        $Leaf = $this->site(3, 'inherit');
        $Leaf->expects(self::never())->method('getParents');

        $settings = BreadcrumbSettings::resolve($Leaf, [$Root, $Branch, $Leaf], false, 'afterHeader');
        self::assertSame(['visible' => true, 'position' => 'afterMenu'], $settings);
        $settings = BreadcrumbSettings::resolve($Leaf, [$Root, $Leaf], false, 'afterMenu');
        self::assertSame(['visible' => false, 'position' => 'afterHeader'], $settings);
    }

    public function testMissingRouteUsesPageAncestors(): void
    {
        $Branch = $this->site(2, 'showDescendants', 'afterHeader');
        $Leaf = $this->site(3, '');
        $Leaf->method('getParents')->willReturn([$Branch]);

        self::assertSame(
            ['visible' => true, 'position' => 'afterHeader'],
            BreadcrumbSettings::resolve($Leaf, [], false, null)
        );
    }

    public function testSamePageIdInAnotherProjectUsesOwnAncestors(): void
    {
        $OtherPage = $this->site(7, '');
        $Leaf = $this->site(7, '');
        $Leaf->method('getParents')->willReturn([]);

        self::assertSame(
            ['visible' => false, 'position' => 'afterHeader'],
            BreadcrumbSettings::resolve($Leaf, [$this->site(1, 'showBranch'), $OtherPage], false, 'afterHeader')
        );
    }

    private function site(int $id, string $rule, string $position = ''): Site
    {
        $Site = $this->createMock(Site::class);
        $Site->method('getId')->willReturn($id);
        $Site->method('getProject')->willReturn($this->createStub(Project::class));
        $Site->method('getAttribute')->willReturnMap([
            ['templatePresentation.breadcrumb.visibility', $rule],
            ['templatePresentation.breadcrumb.position', $position]
        ]);
        return $Site;
    }
}
