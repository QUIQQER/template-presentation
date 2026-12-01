<?php

declare(strict_types=1);

namespace QUITests\TemplatePresentation;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use QUI\Bricks\Manager;
use QUI\Controls\Breadcrumb;
use QUI\Interfaces\Projects\Site;
use QUI\QDOM;
use QUI\Template;
use Smarty;

final class BreadcrumbEventsTest extends TestCase
{
    /** @param list<string> $expected */
    #[DataProvider('positions')]
    public function testPageRendersEventsInOrder(bool $visible, string $position, array $expected): void
    {
        $Bricks = $this->createMock(Manager::class);
        $Bricks->method('getBricksByArea')->willReturn([]);
        $Breadcrumb = $this->createMock(Breadcrumb::class);
        $Breadcrumb->expects($visible ? self::once() : self::never())->method('create')->willReturn('[breadcrumb]');

        $Data = new QDOM();
        $Data->setAttributes([
            'Site' => $this->createMock(Site::class),
            'BricksManager' => $Bricks,
            'Breadcrumb' => $Breadcrumb,
            'showBreadcrumb' => $visible,
            'breadcrumbPosition' => $position,
            'breadcrumbAppearance' => 'none'
        ]);
        $Template = $this->getMockBuilder(Template::class)->disableOriginalConstructor()
            ->onlyMethods(['getLayout', 'getLayoutType'])->getMock();
        $Template->setAttribute('TemplateData', $Data);
        $Template->method('getLayoutType')->willReturn('layout/noSidebar');
        $Template->method('getLayout')->willReturn('');

        require_once OPT_DIR . 'smarty/smarty/libs/bootstrap.php';
        $Engine = new Smarty();
        $Engine->setCompileDir(VAR_DIR . 'cache/presentation-layout-tests');
        $Engine->assign('Template', $Template);
        $directory = dirname(__DIR__, 3) . '/';
        $Engine->registerPlugin('function', 'fetch', static function (array $params) use ($directory, $Engine): string {
            $child = $Engine->createTemplate($directory . $params['template']);
            $child->assign($params);
            return $child->fetch();
        });
        $Engine->registerPlugin('function', 'template_event', static function (array $params): string {
            $event = substr($params['name'], strlen('quiqqer::template::body::'));
            return '[' . $event . ']';
        });

        $output = $Engine->fetch($directory . 'template/page.html');
        preg_match_all(
            '/\[(beforeBreadcrumb|breadcrumb|afterBreadcrumb|afterHeader|beforeHeaderSuffix)\]/',
            $output,
            $matches
        );
        self::assertSame($expected, $matches[1]);
    }

    /** @return iterable<string, array{bool, string, list<string>}> */
    public static function positions(): iterable
    {
        yield 'before header' => [
            true, 'afterMenu', ['beforeBreadcrumb', 'breadcrumb', 'afterBreadcrumb', 'afterHeader', 'beforeHeaderSuffix']
        ];
        yield 'after header' => [
            true, 'afterHeader', ['afterHeader', 'beforeBreadcrumb', 'breadcrumb', 'afterBreadcrumb', 'beforeHeaderSuffix']
        ];
        yield 'hidden before header' => [false, 'afterMenu', ['afterHeader', 'beforeHeaderSuffix']];
        yield 'hidden after header' => [false, 'afterHeader', ['afterHeader', 'beforeHeaderSuffix']];
    }
}
