<?php

declare(strict_types=1);

namespace QUITests\TemplatePresentation;

use DOMDocument;
use DOMXPath;
use PHPUnit\Framework\TestCase;
use QUI\Locale;
use Smarty;

final class ColorModeSwitchTemplateTest extends TestCase
{
    public function testTranslatedDropdownLabelSurvivesAttributeEscaping(): void
    {
        require_once OPT_DIR . 'smarty/smarty/libs/bootstrap.php';
        $Engine = new Smarty();
        $Engine->setCompileDir(VAR_DIR . 'cache/presentation-layout-tests');
        $Engine->addPluginsDir(OPT_DIR . 'quiqqer/smarty4/src/QUI/Smarty/plugins_qui');
        $Engine->registerPlugin('function', 'fetch', static fn (): string => '');

        $label = 'Mode "light" & <bright>';
        $Locale = $this->createMock(Locale::class);
        $Locale->method('get')->willReturn($label);
        $Engine->assign(['view' => 'dropdown', 'mode' => 'system', 'QUIQQER_LOCALE' => $Locale]);
        $html = $Engine->fetch(dirname(__DIR__, 3) . '/template/colorModeSwitch.html');

        $Dom = new DOMDocument();
        $Dom->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
        $Path = new DOMXPath($Dom);
        self::assertSame($label, $Path->evaluate('string(//*[@data-view="dropdown"]/@data-option-light)'));
        self::assertSame($label, $Path->evaluate('string(//button/@data-label-light)'));
    }
}
