<?php

declare(strict_types=1);

namespace QUITests\TemplatePresentation;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use QUI\Bricks\Manager;
use QUI\Interfaces\Projects\Site;
use QUI\QDOM;
use QUI\Template;
use Smarty;

final class TemplateDataLayoutTest extends TestCase
{
    #[DataProvider('layouts')]
    public function testLayoutReadsPageDataFromTemplate(string $layout): void
    {
        $Site = $this->createMock(Site::class);
        $Site->method('getAttribute')->willReturnMap([
            ['title', 'Page title from the site'],
            ['short', 'Page summary from the site']
        ]);

        $BricksManager = $this->createMock(Manager::class);
        $BricksManager->method('getBricksByArea')->willReturn([]);

        $TemplateData = new QDOM();
        $TemplateData->setAttributes([
            'BricksManager' => $BricksManager,
            'showHeader' => false,
            'showPageTitle' => true,
            'showPageShort' => true,
            'mainContentSpacingTopCSSVar' => '',
            'mainContentSpacingBottomCSSVar' => ''
        ]);

        $Template = $this->getMockBuilder(Template::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['getBody'])
            ->getMock();
        $body = '<p>Page content</p>';
        $Template->method('getBody')->willReturnCallback(static function () use (&$body): string {
            return $body;
        });
        $Template->setAttribute('TemplateData', $TemplateData);

        require_once OPT_DIR . 'smarty/smarty/libs/bootstrap.php';
        $Engine = new Smarty();
        $Engine->setCompileDir(VAR_DIR . 'cache/presentation-layout-tests');
        $Engine->assign(['Template' => $Template, 'Site' => $Site]);
        $file = dirname(__DIR__, 3) . '/layout/' . $layout . '.html';

        $output = $Engine->fetch($file);
        self::assertStringContainsString('class="tpl-page-content', $output);
        self::assertStringContainsString('Page title from the site', $output);
        self::assertStringContainsString('Page summary from the site', $output);
        self::assertStringContainsString('<p>Page content</p>', $output);
        self::assertStringNotContainsString('default-content', $output, 'The site type owns its editorial fields.');

        $TemplateData->setAttribute('showHeader', true);

        self::assertStringNotContainsString('page-intro', $Engine->fetch($file));

        $body = '';
        $TemplateData->setAttribute('showHeader', false);
        $emptyLayout = $Engine->fetch($file);
        self::assertStringNotContainsString('tpl-page-content', $emptyLayout);
        self::assertStringNotContainsString('page-intro', $emptyLayout);
    }

    /** @return iterable<string, array{string}> */
    public static function layouts(): iterable
    {
        yield 'start page' => ['startPage'];
        yield 'full width' => ['fullWidth'];
        yield 'no sidebar' => ['noSidebar'];
        yield 'narrow content' => ['noSidebarSmall'];
        yield 'left sidebar' => ['leftSidebar'];
        yield 'right sidebar' => ['rightSidebar'];
    }
}
