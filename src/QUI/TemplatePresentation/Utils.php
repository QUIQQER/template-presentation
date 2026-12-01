<?php

/**
 * This file contains QUI\TemplatePresentation\Utils
 */

namespace QUI\TemplatePresentation;

use QUI;
use QUI\Exception;
use QUI\Projects\Colors;

use function count;

/**
 * Help Class for Template Presentation
 */
class Utils
{
    private static QUI\Projects\Project $Project;

    private static QUI\Projects\Site $Site;

    /**
     * @param Array<string, mixed> $params
     *
     * @return Array<string, mixed>
     * @throws Exception
     */
    public static function getConfig(array $params): array
    {
        $cacheName = md5($params['Project']->getName() . $params['Project']->getLang() . $params['Site']->getId());

        try {
            return QUI\Cache\Manager::get(
                'quiqqer/templatePresentation/' . $cacheName
            );
        } catch (QUI\Exception $Exception) {
        }

        $config = [];

        /* @var $Project QUI\Projects\Project */
        $Project = $params['Project'];
        $Template = $params['Template'];
        $Site = $params['Site'];

        self::$Project = $Project;
        self::$Site = $Site;

        /**
         * no header?
         * no breadcrumb?
         *
         * own site type
         */

        $showHeader = false;
        $showBreadcrumb = false;

        switch ($Template->getLayoutType()) {
            case 'layout/startPage':
                $showHeader = $Project->getConfig('templatePresentation.settings.showHeaderStartPage');
                $showBreadcrumb = $Project->getConfig('templatePresentation.settings.showBreadcrumbStartPage');
                break;

            case 'layout/noSidebar':
                $showHeader = $Project->getConfig('templatePresentation.settings.showHeaderNoSidebar');
                $showBreadcrumb = $Project->getConfig('templatePresentation.settings.showBreadcrumbNoSidebar');
                break;

            case 'layout/fullWidth':
                $showBreadcrumb = $Project->getConfig('templatePresentation.settings.showBreadcrumbFullWidth');
                break;

            case 'layout/noSidebarSmall':
                $showHeader = $Project->getConfig('templatePresentation.settings.showHeaderNoSidebarSmall');
                $showBreadcrumb = $Project->getConfig('templatePresentation.settings.showBreadcrumbNoSidebarSmall');
                break;

            case 'layout/rightSidebar':
                $showHeader = $Project->getConfig('templatePresentation.settings.showHeaderRightSidebar');
                $showBreadcrumb = $Project->getConfig('templatePresentation.settings.showBreadcrumbRightSidebar');
                break;

            case 'layout/leftSidebar':
                $showHeader = $Project->getConfig('templatePresentation.settings.showHeaderLeftSidebar');
                $showBreadcrumb = $Project->getConfig('templatePresentation.settings.showBreadcrumbLeftSidebar');
                break;
        }

        $showPageTitle = false;
        $showPageShort = false;
        $mainContentSpacingTop = 'base';
        $mainContentSpacingBottom = 'base';

        if ($Project->getConfig('templatePresentation.settings.showTitle')) {
            $showPageTitle = $Project->getConfig('templatePresentation.settings.showTitle');
        }

        if ($Project->getConfig('templatePresentation.settings.showShort')) {
            $showPageShort = $Project->getConfig('templatePresentation.settings.showShort');
        }

        if ($Project->getConfig('templatePresentation.settings.mainContentSpacingTop')) {
            $mainContentSpacingTop = $Project->getConfig('templatePresentation.settings.mainContentSpacingTop');
        }

        if ($Project->getConfig('templatePresentation.settings.mainContentSpacingBottom')) {
            $mainContentSpacingBottom = $Project->getConfig('templatePresentation.settings.mainContentSpacingBottom');
        }

        /* site own show title */
        switch ($Site->getAttribute('templatePresentation.showTitle')) {
            case 'show':
                $showPageTitle = true;
                break;
            case 'hide':
                $showPageTitle = false;
                break;
        }

        /* site own show short description */
        switch ($Site->getAttribute('templatePresentation.showShort')) {
            case 'show':
                $showPageShort = true;
                break;
            case 'hide':
                $showPageShort = false;
                break;
        }

        /* site own show header */
        switch ($Site->getAttribute('templatePresentation.showHeader')) {
            case 'show':
                $showHeader = true;
                break;
            case 'hide':
                $showHeader = false;
                break;
        }

        /* site own main content spacing top */
        switch ($Site->getAttribute('templatePresentation.mainContent.spacingTop')) {
            case 'disabled':
            case 'small':
            case 'base':
            case 'medium':
            case 'large':
            case 'extraLarge':
                $mainContentSpacingTop = $Site->getAttribute('templatePresentation.mainContent.spacingTop');
        }

        /* site own main content spacing bottom */
        switch ($Site->getAttribute('templatePresentation.mainContent.spacingBottom')) {
            case 'disabled':
            case 'small':
            case 'base':
            case 'medium':
            case 'large':
            case 'extraLarge':
                $mainContentSpacingBottom = $Site->getAttribute('templatePresentation.mainContent.spacingBottom');
        }

        /* page custom class */
        $customClass = $Site->getAttribute('templatePresentation.pageCustomClass');
        $pageCustomClass = false;

        if ($customClass) {
            $pageCustomClass = 'templatePresentation__' . $customClass;
            $pageCustomClass .= ' ' . $customClass;
        }

        /**
         * Dropdown Language switch
         */
        $showLangSelect = false;
        $showFlag = false;
        $showText = false;

        switch ($Project->getConfig('templatePresentation.settings.dropdownLangNav')) {
            case 'flag':
                $showFlag = true;
                $showLangSelect = true;
                break;

            case 'text':
                $showText = 'abbreviation';
                $showLangSelect = true;
                break;

            case 'flagAndText':
                $showFlag = true;
                $showText = 'abbreviation';
                $showLangSelect = true;
                break;
        }

        $langSelectPosition = match ($Project->getConfig('templatePresentation.settings.dropdownLangNavPosition')) {
            'footer', 'navAndFooter' => $Project->getConfig('templatePresentation.settings.dropdownLangNavPosition'),
            default => 'nav'
        };

        /**
         * Nav
         */
        $navStyle = match ($Project->getConfig('templatePresentation.settings.navStyle')) {
            'default', 'none', 'defaultWithBigButtons', 'pill' => $Project->getConfig(
                'templatePresentation.settings.navStyle'
            ),
            default => 'default'
        };

        /**
         * Overline (default style, rendered as data-tpl-overline on <body>)
         */
        $overlineStyle = $Project->getConfig('templatePresentation.settings.overline.style');
        $allowedOverlineStyles = [
            'line',
            'dot',
            'bar',
            'number',
            'line-number',
            'badge',
            'badge-dot',
            'badge-ghost',
            'underline',
            'slash',
            'hash',
            'hash-fa',
            'plain'
        ];

        if (!in_array($overlineStyle, $allowedOverlineStyles, true)) {
            $overlineStyle = 'line';
        }

        $navHeight = (int)self::$Project->getConfig('templatePresentation.settings.navBarHeight');
        $navPos = self::$Project->getConfig('templatePresentation.settings.navPos');
        $navBarScrollOffset = self::$Project->getConfig('templatePresentation.settings.navBarScrollOffset');

        if ($navBarScrollOffset === null || $navBarScrollOffset === '') {
            $navBarScrollOffset = 50;
        }

        $navBarScrollOffset = max(0, (int)$navBarScrollOffset);

        /**
         * Scroll offset
         */
        $scrollOffset = 0;

        if (($navPos === 'fix' || $navPos === 'autoHide') && $navHeight > 0) {
            $scrollOffset = $navHeight + 10;
        }

        /**
         * css settings
         */
        $headerArea = $params['headerArea'];
        $cssVariables = self::getCssVariables($headerArea, $showHeader, $navHeight, $navPos, $scrollOffset);

        /**
         * Nav bar initial transparent
         */
        $navInitialTransparent = false;
        $logoForTransparentNav = false;

        if ($headerArea || $showHeader) {
            $navInitialTransparent = $Project->getConfig('templatePresentation.settings.navBarInitialTransparent');

            // site settings
            $navInitialTransparent = match ($Site->getAttribute('templatePresentation.nav.initialTransparent')) {
                'enable' => true,
                'disable' => false,
                default => $navInitialTransparent
            };

            $siteNavBarScrollOffset = $Site->getAttribute('templatePresentation.nav.scrollOffset');

            if ($siteNavBarScrollOffset !== null && $siteNavBarScrollOffset !== '') {
                $navBarScrollOffset = max(0, (int)$siteNavBarScrollOffset);
            }

            if (
                $navInitialTransparent && $Project->getConfig(
                    'templatePresentation.settings.navBarInitialTransparentLogo'
                )
            ) {
                $logoForTransparentNav = $Project->getConfig(
                    'templatePresentation.settings.navBarInitialTransparentLogo'
                );
            }

            // site setting for alternate logo (for transparent nav)
            if ($navInitialTransparent && $Site->getAttribute('templatePresentation.nav.initialTransparent.logo')) {
                $logoForTransparentNav = $Site->getAttribute('templatePresentation.nav.initialTransparent.logo');
            }
        }

        /**
         * Include demo css
         */
        $includeDemoCss = $Project->getConfig('templatePresentation.settings.includeDemoStyling');
        $contentTablesScrollable = $Project->getConfig(
            'templatePresentation.settings.typography.contentTablesScrollable'
        );
        $logoTitle = self::resolveLocalizedConfigText(
            $Project->getConfig('templatePresentation.settings.logoTitle'),
            $Project->getLang()
        );
        $breadcrumbShowTitle = $Project->getConfig('templatePresentation.settings.breadcrumb.showTitle');
        $breadcrumbTitleText = self::resolveLocalizedConfigText(
            $Project->getConfig('templatePresentation.settings.breadcrumb.titleText'),
            $Project->getLang()
        );
        $breadcrumbFirstItemText = self::resolveLocalizedConfigText(
            $Project->getConfig(
                'templatePresentation.settings.breadcrumb.firstItemText'
            ),
            $Project->getLang()
        );
        $breadcrumbFontSize = $Project->getConfig('templatePresentation.settings.breadcrumb.fontSize');
        $breadcrumbSeparator = $Project->getConfig('templatePresentation.settings.breadcrumb.separator');
        $breadcrumbLastItemStyle = $Project->getConfig('templatePresentation.settings.breadcrumb.lastItemStyle');
        $breadcrumbSpacing = $Project->getConfig('templatePresentation.settings.breadcrumb.spacing');
        $breadcrumbAppearance = $Project->getConfig('templatePresentation.settings.breadcrumb.appearance');
        $allowedSpacingValues = ['disabled', 'small', 'normal', 'large'];
        $allowedBreadcrumbAppearances = [
            'none',
            'default',
            'subtle-surface',
            'pill-surface',
            'pill-border'
        ];

        if (!in_array($breadcrumbSpacing, $allowedSpacingValues, true)) {
            $breadcrumbSpacing = 'normal';
        }

        if (!in_array($breadcrumbAppearance, $allowedBreadcrumbAppearances, true)) {
            $breadcrumbAppearance = 'default';
        }

        $toTopBarStyle = $Project->getConfig('templatePresentation.settings.footer.toTopStyle');
        $allowedToTopBarStyles = ['default', 'outline', 'outline-light', 'badge', 'dashed', 'stacked'];

        if (!in_array($toTopBarStyle, $allowedToTopBarStyles, true)) {
            $toTopBarStyle = 'default';
        }

        // active by default: only an explicitly saved "0" disables the bar
        $showToTopBar = $Project->getConfig('templatePresentation.settings.footer.showToTop') !== '0';

        $breadcrumb = [];

        if (in_array($breadcrumbShowTitle, ['enable', 'disable'], true)) {
            $breadcrumb['showTitle'] = $breadcrumbShowTitle;
        }

        if ($breadcrumbTitleText) {
            $breadcrumb['titleText'] = $breadcrumbTitleText;
        }

        if ($breadcrumbFirstItemText) {
            $breadcrumb['firstItemText'] = $breadcrumbFirstItemText;
        }

        if ($breadcrumbFontSize) {
            $breadcrumb['fontSize'] = $breadcrumbFontSize;
        }

        if ($breadcrumbSeparator) {
            $breadcrumb['separator'] = $breadcrumbSeparator;
        }

        if ($breadcrumbLastItemStyle) {
            $breadcrumb['lastItemStyle'] = $breadcrumbLastItemStyle;
        }

        $breadcrumb['paddingBlock'] = 'var(--qui-tpl-breadcrumb-spacing)';

        $config += [
            'showHeader' => $showHeader,
            'showBreadcrumb' => $showBreadcrumb,
            'breadcrumbPosition' => $Project->getConfig('templatePresentation.settings.breadcrumb.position'),
            'breadcrumb' => $breadcrumb,
            'cssVariables' => $cssVariables,
            'typeClass' => 'type-' . str_replace(['/', ':'], '-', $Site->getAttribute('type')),
            'navPos' => $navPos,
            'navStyle' => $navStyle,
            'overlineStyle' => $overlineStyle,
            'navBarScrollOffset' => $navBarScrollOffset,
            'scrollOffset' => $scrollOffset,
            'searchData' => self::getSearchData(),
            'navInitialTransparent' => $navInitialTransparent,
            'logoForTransparentNav' => $logoForTransparentNav,
            'headerArea' => $headerArea,
            'showPageTitle' => $showPageTitle,
            'showPageShort' => $showPageShort,
            'breadcrumbAppearance' => $breadcrumbAppearance,
            'toTopBarStyle' => $toTopBarStyle,
            'showToTopBar' => $showToTopBar,
            'footerBackground' => self::getFooterBackground(),
            'pageCustomClass' => $pageCustomClass,
            'logoSize' => self::getLogoSize(),
            'logoTitle' => $logoTitle,
            'useSlideOutMenu' => true, // for now is always true because quiqqer use currently only SlideOut nav
            'includeDemoCss' => $includeDemoCss,
            'contentTablesScrollable' => $contentTablesScrollable,
            'mainContentSpacingTopCSSVar' => self::getSpacingVariable($mainContentSpacingTop, 'top'),
            'mainContentSpacingBottomCSSVar' => self::getSpacingVariable($mainContentSpacingBottom, 'bottom'),
            'socialData' => self::getSocialData(),
            'showSocialInMenu' => $Project->getConfig('templatePresentation.settings.social.show.nav'),
            'showSocialInFooter' => $Project->getConfig('templatePresentation.settings.social.show.footer'),

            'showLangSelect' => $showLangSelect,
            'showLangSelectNav' => $showLangSelect && $langSelectPosition !== 'footer',
            'showLangSelectFooter' => $showLangSelect && $langSelectPosition !== 'nav',
            'showFlag' => $showFlag,
            'showText' => $showText,
        ];

        // set cache
        QUI\Cache\Manager::set(
            'quiqqer/templatePresentation/' . $cacheName,
            $config
        );

        return $config;
    }

    /**
     * @return array{image: string, fit: string, position: string}
     */
    private static function getFooterBackground(): array
    {
        $prefix = 'templatePresentation.settings.footer.';
        $enabled = in_array(self::$Project->getConfig($prefix . 'backgroundImageEnabled'), [true, 1, '1'], true);
        $image = self::$Project->getConfig($prefix . 'backgroundImage');
        $fit = self::$Project->getConfig($prefix . 'backgroundImageFit');
        $position = self::$Project->getConfig($prefix . 'backgroundImagePosition');
        $positions = [
            'left top', 'center top', 'right top',
            'left center', 'center center', 'right center',
            'left bottom', 'center bottom', 'right bottom'
        ];

        return [
            'image' => $enabled && is_string($image) ? trim($image) : '',
            'fit' => in_array($fit, ['cover', 'contain'], true) ? $fit : 'cover',
            'position' => in_array($position, $positions, true) ? $position : 'center center'
        ];
    }

    /**
     * Add a suffix to brick css class(es)
     *
     * @param string[] $classes
     *
     * @return string
     */
    public static function convertBrickCSSClass(array $classes): string
    {
        if (count($classes) < 1) {
            return '';
        }

        $text = '';

        foreach ($classes as $classString) {
            $text .= ' brick-container__' . $classString;
        }

        return $text;
    }

    // region brick settings

    /**
     * Get logo size as an array
     *
     * @return array{width: int, height: int}
     */
    private static function getLogoSize(): array
    {
        $Logo = self::$Project->getMedia()->getLogoImage();
        $navbarHeight = (int)self::$Project->getConfig('templatePresentation.settings.navBarHeight');
        $height = (int)self::$Project->getConfig('templatePresentation.settings.logoHeight');
        $width = (int)self::$Project->getConfig('templatePresentation.settings.logoWidth');

        if (!$height || $height < 0) {
            $height = $navbarHeight;
        }

        if ($Logo) {
            try {
                if (!$width) {
                    $width = $Logo->getResizeSize(false, $height)['width'];
                }
            } catch (QUI\Exception $Exception) {
                QUI\System\Log::addNotice($Exception->getMessage());
            }
        }

        return [
            'width' => $width,
            'height' => $height
        ];
    }

    /**
     * Get css variable declaration for background color depend on given brick setting
     *
     * @param QUI\Bricks\Brick $Brick
     * @return string
     * @throws QUI\Exception
     */
    public static function getBrickBgColorCssVar(QUI\Bricks\Brick $Brick): string
    {
        $setting = $Brick->getSetting('enableBrickBgColor');

        if ($setting === 'disable') {
            return '';
        }

        $bgColor = $Brick->getSetting('brickBgColor');

        if ($setting === 'enable.useTemplateSetting') {
            $Project = self::getBrickProject($Brick);

            $bgColor = $Project->getConfig('templatePresentation.settings.bricks.bgColor');
        }

        if (!$bgColor) {
            return '';
        }

        $bgColor = Colors::toCss($bgColor);
        return $bgColor === '' ? '' : '--qui-tpl-brick-backgroundColor: ' . $bgColor . ';';
    }

    /**
     * Get css variable declaration for text color depend on given brick setting
     *
     * @param QUI\Bricks\Brick $Brick
     * @return string
     * @throws QUI\Exception
     */
    public static function getBrickTextColorCssVar(QUI\Bricks\Brick $Brick): string
    {
        $setting = $Brick->getSetting('enableBrickTextColor');

        if ($setting === 'disable') {
            return '';
        }

        $color = $Brick->getSetting('brickTextColor');

        if ($setting === 'enable.useTemplateSetting') {
            $Project = self::getBrickProject($Brick);

            $color = $Project->getConfig('templatePresentation.settings.bricks.textColor');
        }

        if (!$color) {
            return '';
        }

        $color = Colors::toCss($color);
        return $color === '' ? '' : '--qui-tpl-brick-textColor: ' . $color . ';';
    }

    private static function getBrickProject(QUI\Bricks\Brick $Brick): QUI\Projects\Project
    {
        $Site = $Brick->getAttribute('Site');

        if ($Site instanceof QUI\Interfaces\Projects\Site) {
            return $Site->getProject();
        }

        return QUI::getProjectManager()->getProject((string)$Brick->getAttribute('project'));
    }

    // endregion

    /**
     * Return spacing css variable declaration (top or bottom).
     * This row spacing variable is defined in template variable.css file.
     *
     * Examples:
     *    --qui-tpl-spacing--top:  var(--qui-row-spacing--base);
     *    --qui-tpl-spacing--top:  var(--qui-row-spacing--small);
     *    --qui-tpl-spacing--bottom:  var(--qui-row-spacing--extraLarge);
     *
     * @param string $value // allowed values: 'disabled', 'extraSmall', 'small', 'base', 'medium', 'large', 'extraLarge'
     * @param string $pos // only 'top' and 'bottom' are allowed
     * @return string
     */
    public static function getSpacingVariable(string $value, string $pos): string
    {
        if (!$pos) {
            return '';
        }

        if (!$value) {
            $value = 'base';
        }

        if ($pos !== 'top' && $pos !== 'bottom') {
            return '';
        }

        return '--qui-tpl-spacing--' . $pos . ': var(--qui-row-spacing--' . $value . ');';
    }

    /**
     * Get custom css variable declaration by given name and value.
     *
     * Examples:
     *    --qui-tpl-VAR_NAME: var(--theme--qui-tpl-VAR_NAME, VALUE);
     *
     * @param string $name
     * @param string $value
     * @return string
     */
    public static function getCustomVariable(string $name, string $value): string
    {
        if (!$name || !$value) {
            return '';
        }

        $variable = '--qui-tpl-' . $name . ': ';
        $value = 'var(--theme--qui-tpl-' . $name . ',' . $value . ');';

        return $variable . $value;
    }

    /**
     * Returns social data as an array with url, icon and title
     *
     * @return array<int, array{url: string, icon: string, title: string}>
     */
    public static function getSocialData(): array
    {
        if (
            !self::$Project->getConfig('templatePresentation.settings.social.show.nav') &&
            !self::$Project->getConfig('templatePresentation.settings.social.show.footer')
        ) {
            return [];
        }

        $socials = [
            'facebook' => 'fa-square-facebook',
            'x' => 'fa-x-twitter',
            'instagram' => 'fa-instagram',
            'linkedin' => 'fa-linkedin',
            'pinterest' => 'fa-pinterest',
            'youtube' => 'fa-youtube',
            'tiktok' => 'fa-tiktok',
            'whatsapp' => 'fa-whatsapp',
            'telegram' => 'fa-telegram',
            'github' => 'fa-github',
            'gitlab' => 'fa-gitlab',
        ];

        $result = [];
        $Locale = QUI::getLocale();

        foreach ($socials as $key => $icon) {
            $url = self::$Project->getConfig('templatePresentation.settings.social.' . $key);

            if (!empty($url)) {
                $result[] = [
                    'url' => $url,
                    'icon' => $icon,
                    'title' => $Locale->get('quiqqer/template-presentation', 'frontend.social.' . $key)
                ];
            }
        }

        return $result;
    }

    /**
     * Resolve a multilingual config value for the current project language.
     * If no text exists for the language, an empty string is returned so
     * frontend defaults can take over.
     */
    protected static function resolveLocalizedConfigText(mixed $value, string $language): string
    {
        if (!is_string($value)) {
            return '';
        }

        $value = trim($value);

        if ($value === '') {
            return '';
        }

        $decoded = json_decode($value, true);

        if (!is_array($decoded)) {
            return $value;
        }

        $localizedValue = $decoded[$language] ?? '';

        if (!is_string($localizedValue)) {
            return '';
        }

        return trim($localizedValue);
    }

    /**
     * Returns search data and settings for the template.
     *
     * @return array{
     *     searchType: string,
     *     searchUrl: string,
     *     searchDataQui: string,
     * }
     * @throws QUI\Exception If an error occurs while fetching the search sites.
     */
    public static function getSearchData(): array
    {
        if (self::$Project->getConfig('templatePresentation.settings.search') === 'hide') {
            return [
                'searchType' => '',
                'searchUrl' => '',
                'searchDataQui' => '',
            ];
        }

        $siteTypes = ['quiqqer/sitetypes:types/search'];
        $searchDataQui = '';

        /* check if quiqqer search package is installed */
        if (QUI::getPackageManager()->isInstalled('quiqqer/search')) {
            $siteTypes[] = 'quiqqer/search:types/search';
            $searchDataQui = 'package/quiqqer/search/bin/controls/SuggestLazy';
        }

        $searchSites = self::$Project->getSites([
            'where' => [
                'type' => [
                    'type' => 'IN',
                    'value' => $siteTypes,
                ]
            ],
            'limit' => 1,
            'active' => 1
        ]);

        if (!is_array($searchSites) || empty($searchSites)) {
            return [
                'searchType' => '',
                'searchUrl' => '',
                'searchDataQui' => '',
            ];
        }

        try {
            $SearchSite = current($searchSites);
            $searchUrl = $SearchSite->getUrlRewritten();
        } catch (QUI\Exception $Exception) {
            QUI\System\Log::addNotice($Exception->getMessage());
            return [
                'searchType' => '',
                'searchUrl' => '',
                'searchDataQui' => '',
            ];
        }

        $searchType = match (self::$Project->getConfig('templatePresentation.settings.search')) {
            'input' => 'input',
            'inputAndIcon' => 'inputAndIcon',
            default => '',
        };

        return [
            'searchType' => $searchType,
            'searchUrl' => $searchUrl,
            'searchDataQui' => $searchDataQui,
        ];
    }

    /**
     * Returns an array of CSS variables for the template presentation.
     * These variables include general layout, color, typography, navigation,
     * page header, and footer settings, which are used to dynamically generate
     * CSS custom properties for the frontend.
     *
     * @param bool $headerArea Whether the header area is enabled (affects certain CSS variables).
     * @param bool $showHeader Whether the page header (hero) is enabled (affects certain CSS variables).
     * @param int $navHeight Navigation height in pixels.
     * @param string $navPos Navigation position setting, e.g. fix, autoHide, sticky or scroll.
     * @param int $scrollOffset Scroll offset in pixels for anchor navigation.
     * @return array<string, mixed> Associative array of CSS variable names and their values.
     */
    protected static function getCssVariables(
        bool $headerArea = false,
        bool $showHeader = false,
        int $navHeight = 0,
        string $navPos = '',
        int $scrollOffset = 0
    ): array {
        /**
         * colors & typography
         */
        $bodyColor = '{"type":"color","light":"#3b3b3a","dark":"#e5e7eb"}';
        $bodyFontSize = '16px';
        $bodyFontWeight = '400'; /* normal */
        $headingColor = '';
        $headingFontWeight = '700'; /* bold */

        $colorMain = Palette::getDefaultPrimaryColor();
        $colorMainContrast = '#ffffff';
        $btnTextColor = '#ffffff';

        // footer
        $footerBgColor = '{"type":"color","light":"#eeeeee","dark":"#1c2128"}';
        $footerTextColor = '';
        $footerLinkColor = '';
        $footerLinkColorHover = '';

        /* footer colors */
        if (self::$Project->getConfig('templatePresentation.settings.colorFooterBackground')) {
            $footerBgColor = self::$Project->getConfig('templatePresentation.settings.colorFooterBackground');
        }

        if (self::$Project->getConfig('templatePresentation.settings.colorFooterFont')) {
            $footerTextColor = self::$Project->getConfig('templatePresentation.settings.colorFooterFont');
        }

        if (self::$Project->getConfig('templatePresentation.settings.colorFooterLink')) {
            $footerLinkColor = self::$Project->getConfig('templatePresentation.settings.colorFooterLink');
        }

        if (self::$Project->getConfig('templatePresentation.settings.colorFooterLinkHover')) {
            $footerLinkColorHover = self::$Project->getConfig('templatePresentation.settings.colorFooterLinkHover');
        }

        /* primary / main colors */
        if (self::$Project->getConfig('templatePresentation.settings.colorMain')) {
            $colorMain = self::$Project->getConfig('templatePresentation.settings.colorMain');
        }

        if (self::$Project->getConfig('templatePresentation.settings.colorMainContrast')) {
            $colorMainContrast = self::$Project->getConfig('templatePresentation.settings.colorMainContrast');
        }

        if (self::$Project->getConfig('templatePresentation.settings.buttonFontColor')) {
            $btnTextColor = self::$Project->getConfig('templatePresentation.settings.buttonFontColor');
        }

        if (self::$Project->getConfig('templatePresentation.settings.colorMainContentFont')) {
            $bodyColor = self::$Project->getConfig('templatePresentation.settings.colorMainContentFont');
        }

        if (self::$Project->getConfig('templatePresentation.settings.typography.text.fontWeight')) {
            $bodyFontWeight = self::$Project->getConfig('templatePresentation.settings.typography.text.fontWeight');
        }

        if (self::$Project->getConfig('templatePresentation.settings.typography.text.fontSize')) {
            $bodyFontSize = self::$Project->getConfig('templatePresentation.settings.typography.text.fontSize') . 'px';
        }

        if (self::$Project->getConfig('templatePresentation.settings.headingColor')) {
            $headingColor = self::$Project->getConfig('templatePresentation.settings.headingColor');
        }

        if (self::$Project->getConfig('templatePresentation.settings.typography.heading.fontWeight')) {
            $headingFontWeight = self::$Project->getConfig(
                'templatePresentation.settings.typography.heading.fontWeight'
            );
        }

        $overlineColor = 'inherit';

        if (self::$Project->getConfig('templatePresentation.settings.overline.textColor') === 'primary') {
            $overlineColor = 'var(--qui-colors-primary)';
        }

        /**
         * Nav
         */
        $navBgColor = '{"type":"color","light":"#2d4d88","dark":"#1c2128"}';
        $navBgColorScrolled = $navBgColor;
        $navLinkColor = '#ffffff';
        $navLinkColorHover = $navLinkColor;
        $navLinkBgColorHover = '';
        $navInitialTransparentLinkColor = $navLinkColor;
        $navInitialTransparentLinkColorHover = $navLinkColorHover;
        $navInitialTransparentLinkBgColorHover = '';
        $navMobileTextColor = '#ffffff';
        $navMobileBgColor = '{"type":"color","light":"#252122","dark":"#1c2128"}';

        if (self::$Project->getConfig('templatePresentation.settings.navBarBgColor')) {
            $navBgColor = self::$Project->getConfig('templatePresentation.settings.navBarBgColor');
        }

        if (self::$Project->getConfig('templatePresentation.settings.navBarLinkColor')) {
            $navLinkColor = self::$Project->getConfig('templatePresentation.settings.navBarLinkColor');
            $navLinkColorHover = $navLinkColor;
            $navInitialTransparentLinkColor = $navLinkColor;
            $navInitialTransparentLinkColorHover = $navLinkColor;
        }

        if (self::$Project->getConfig('templatePresentation.settings.navBarLinkColorHover')) {
            $navLinkColorHover = self::$Project->getConfig('templatePresentation.settings.navBarLinkColorHover');
            $navInitialTransparentLinkColorHover = $navLinkColorHover;
        }

        if (self::$Project->getConfig('templatePresentation.settings.navBarLinkBgColorHover')) {
            $navLinkBgColorHover = self::$Project->getConfig('templatePresentation.settings.navBarLinkBgColorHover');
            $navInitialTransparentLinkBgColorHover = $navLinkBgColorHover;
        }

        if (self::$Project->getConfig('templatePresentation.settings.navBarInitialTransparentLinkColor')) {
            $navInitialTransparentLinkColor = self::$Project->getConfig(
                'templatePresentation.settings.navBarInitialTransparentLinkColor'
            );
        }

        if (self::$Project->getConfig('templatePresentation.settings.navBarInitialTransparentLinkColorHover')) {
            $navInitialTransparentLinkColorHover = self::$Project->getConfig(
                'templatePresentation.settings.navBarInitialTransparentLinkColorHover'
            );
        }

        if (self::$Project->getConfig('templatePresentation.settings.navBarInitialTransparentLinkBgColorHover')) {
            $navInitialTransparentLinkBgColorHover = self::$Project->getConfig(
                'templatePresentation.settings.navBarInitialTransparentLinkBgColorHover'
            );
        }

        // page settings for nav initial transparent
        if (self::$Site->getAttribute('templatePresentation.nav.initialTransparent.linkColor')) {
            $navInitialTransparentLinkColor = self::$Site->getAttribute(
                'templatePresentation.nav.initialTransparent.linkColor'
            );
        }

        if (self::$Site->getAttribute('templatePresentation.nav.initialTransparent.linkColorHover')) {
            $navInitialTransparentLinkColorHover = self::$Site->getAttribute(
                'templatePresentation.nav.initialTransparent.linkColorHover'
            );
        }

        if (self::$Site->getAttribute('templatePresentation.nav.initialTransparent.linkBgColorHover')) {
            $navInitialTransparentLinkBgColorHover = self::$Site->getAttribute(
                'templatePresentation.nav.initialTransparent.linkBgColorHover'
            );
        }


        if (self::$Project->getConfig('templatePresentation.settings.mobileFontColor')) {
            $navMobileTextColor = self::$Project->getConfig('templatePresentation.settings.mobileFontColor');
        }

        if (self::$Project->getConfig('templatePresentation.settings.mobileMenuBackground')) {
            $navMobileBgColor = self::$Project->getConfig('templatePresentation.settings.mobileMenuBackground');
        }

        $navPositionCSS = 'relative';
        $bodySpacingTop = $navHeight;
        $navAlignment = match (self::$Project->getConfig('templatePresentation.settings.navAlignment')) {
            'center' => 'center',
            'right' => 'flex-end',
            default => 'flex-start'
        };

        if ($navPos === 'sticky' || $navPos === 'fix' || $navPos === 'autoHide') {
            $navPositionCSS = 'sticky';
        }

        /**
         * Page header
         */
//        $mainContentSpacingTop = 'base'; // todo
//        $mainContentSpacingBottom = 'base'; // todo

        $pageHeaderMinHeightDesktop = (int)self::$Project->getConfig('templatePresentation.settings.headerHeightValue');
        $pageHeaderMinHeightMobile = (int)self::$Project->getConfig(
            'templatePresentation.settings.headerHeightValueMobile'
        );

        if (!$pageHeaderMinHeightMobile) {
            $pageHeaderMinHeightMobile = $pageHeaderMinHeightDesktop;
        }

        $pageHeaderTextAlignment = self::$Project->getConfig('templatePresentation.settings.header.textColor');
        $pageHeaderFontColor = self::$Project->getConfig('templatePresentation.settings.header.textColor');

        /* site own header text color */
        switch (self::$Site->getAttribute('templatePresentation.header.textColor.enable')) {
            case 'useSiteSetting':
                $pageHeaderFontColor = self::$Site->getAttribute('templatePresentation.header.textColor.color');
                break;
            case 'useDefaultColor':
                $pageHeaderFontColor = 'inherit';
                break;
        }

        if (!$pageHeaderFontColor) {
            $pageHeaderFontColor = 'inherit';
        }

        $pageHeaderTextColor = $pageHeaderFontColor;
        $pageHeaderHeadingColor = $pageHeaderFontColor;

        if (!$pageHeaderTextAlignment) {
            $pageHeaderTextAlignment = 'center';
        }

        /* site own header text position */
//        switch (self::$Site->getAttribute('templatePresentation.header.textPos')) {
//            case 'flex-start':
//            case 'center':
//            case 'flex-right':
//            $pageHeaderTextAlignment = self::$Site->getAttribute('templatePresentation.header.textPos');
//        }

        // Convert flexbox alignment values (from earlier template settings versions) to text-align values
        $pageHeaderTextAlignment = match ($pageHeaderTextAlignment) {
            'flex-start' => 'left',
            'flex-end' => 'right',
            default => 'center',
        };

        $pageHeaderImgPosition = self::$Project->getConfig('templatePresentation.settings.headerImagePosition');

        if ($headerArea || $showHeader) {
            $bodySpacingTop = 0;
        }

        $variables = [
            /* general */
            'scrollOffset' => $scrollOffset,
            'bodySpacingTop' => $bodySpacingTop,
            'breadcrumbSpacing' => self::getBreadcrumbSpacingCssValue(
                self::$Project->getConfig('templatePresentation.settings.breadcrumb.spacing')
            ),

            /* colors */
            'colorPrimary' => $colorMain,
            'colorPrimaryContrast' => $colorMainContrast,
            'btnTextColor' => $btnTextColor,

            /* typography */
            'bodyFontSize' => $bodyFontSize,
            'bodyColor' => $bodyColor,
            'headingColor' => $headingColor,
            'bodyFontWeight' => $bodyFontWeight,
            'headingFontWeight' => $headingFontWeight,
            'overlineColor' => $overlineColor,

            /* nav */
            'navPosition' => $navPositionCSS,
            'navAlignment' => $navAlignment,
            'navBgColor' => $navBgColor,
            'navBgColorScrolled' => $navBgColorScrolled,
            'navLinkColor' => $navLinkColor,
            'navLinkColorHover' => $navLinkColorHover,
            'navLinkBgColorHover' => $navLinkBgColorHover,
            'navInitialTransparentLinkColor' => $navInitialTransparentLinkColor,
            'navInitialTransparentLinkColorHover' => $navInitialTransparentLinkColorHover,
            'navInitialTransparentLinkBgColorHover' => $navInitialTransparentLinkBgColorHover,
            'navSubMenuBgColor' => '{"type":"color","light":"#fafafa","dark":"#1c2128"}',
            'navHeight' => $navHeight,
            'navMaxWidth' => self::$Project->getConfig('templatePresentation.settings.navMaxWidth'),
            'navMobileBgColor' => $navMobileBgColor,
            'navMobileTextColor' => $navMobileTextColor,

            /* page header */
            'pageHeaderMinHeightDesktop' => $pageHeaderMinHeightDesktop,
            'pageHeaderMinHeightMobile' => $pageHeaderMinHeightMobile,
            'pageHeaderImgPosition' => $pageHeaderImgPosition,
            'pageHeaderTextAlignment' => $pageHeaderTextAlignment,
            'pageHeaderHeadingColor' => $pageHeaderHeadingColor,
            'pageHeaderTextColor' => $pageHeaderTextColor,

            /* footer */
            'footerBgColor' => $footerBgColor,
            'footerTextColor' => $footerTextColor,
            'footerLinkColor' => $footerLinkColor,
            'footerLinkColorHover' => $footerLinkColorHover,
        ];

        $colorKeys = [
            'colorPrimary', 'colorPrimaryContrast', 'btnTextColor', 'bodyColor', 'headingColor',
            'navBgColor', 'navBgColorScrolled', 'navLinkColor', 'navLinkColorHover', 'navLinkBgColorHover',
            'navInitialTransparentLinkColor', 'navInitialTransparentLinkColorHover',
            'navInitialTransparentLinkBgColorHover', 'navSubMenuBgColor', 'navMobileBgColor', 'navMobileTextColor',
            'pageHeaderHeadingColor', 'pageHeaderTextColor', 'footerBgColor', 'footerTextColor',
            'footerLinkColor', 'footerLinkColorHover'
        ];

        foreach ($colorKeys as $key) {
            $variables[$key] = Colors::toCss($variables[$key]);

            if ($key === 'colorPrimary' && $variables[$key] === '') {
                $variables[$key] = Palette::getDefaultPrimaryColor();
            }
        }

        return $variables;
    }

    /**
     * Map the template breadcrumb spacing preset to a breadcrumb control CSS value.
     *
     * @param string|null $spacing
     * @return string
     */
    protected static function getBreadcrumbSpacingCssValue(null | string $spacing): string
    {
        return match ($spacing) {
            'disabled' => '0',
            'small' => '0.5rem',
            'large' => '2rem',
            default => '1rem'
        };
    }
}
