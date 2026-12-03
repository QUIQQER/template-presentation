<?php

$Locale = QUI::getLocale();

/**
 * header area on start page?
 */
$headerArea = false;
$BricksManager = \QUI\Bricks\Manager::init();
if ($Template->getLayoutType() === 'layout/startPage' && $BricksManager->getBricksByArea('header', $Site)) {
    $headerArea = true;
}

/**
 * Template config
 */
$templateData = QUI\TemplatePresentation\Utils::getConfig([
    'headerArea' => $headerArea,
    'Project' => $Project,
    'Site' => $Site,
    'Template' => $Template
]);

/**
 * Set emotion and independent menu recursive
 */
QUI\Utils\Site::setRecursiveAttribute($Site, 'image_emotion');
QUI\Utils\Site::setRecursiveAttribute($Site, 'templatePresentation.independentMenuId');
QUI\Utils\Site::setRecursiveAttribute($Site, 'templatePresentation.independentMenuIdLoggedIn');

// Inhalts Verhalten
if ($Site->getAttribute('templatePresentation.showTitle') || $Site->getAttribute('templatePresentation.showShort')) {
    $Template->setAttribute('content-header', false);
}

/**
 * Mega menu
 */
$menuDropdownIcon = 'fa-solid fa-caret-down';
$SessionUser = QUI::getUserBySession();
$sessionUserIsAuth = QUI::getUsers()->isAuth($SessionUser);
$params = [
    'showStart' => false,
    'subMenuIndicator' => $menuDropdownIcon
];

// menu settings may be multilingual: JSON {lang: menuId}; a language without
// its own menu falls back to the default language. A plain menu id (old
// format) applies to all languages.
$resolveIndependentMenuId = static function ($value) use ($Project) {
    $languages = json_decode((string)$value, true);

    if (!is_array($languages)) {
        return $value;
    }

    $menuId = $languages[$Project->getLang()] ?? '';

    if (empty($menuId)) {
        $menuId = $languages[$Project->getAttribute('default_lang')] ?? '';
    }

    return $menuId;
};

$independentMenuId = $resolveIndependentMenuId(
    $Project->getConfig('templatePresentation.settings.menuId')
);

if (
    $Project->getConfig('templatePresentation.settings.enableIndependentMenu')
    && $independentMenuId
) {
    $params['menuId'] = $independentMenuId;
    $params['showFirstLevelIcons'] = $Project->getConfig('templatePresentation.settings.showFirstLevelIcons');
}

$independentMenuIdLoggedIn = $resolveIndependentMenuId(
    $Project->getConfig('templatePresentation.settings.menuIdLoggedIn')
);

if (
    $Project->getConfig('templatePresentation.settings.enableIndependentMenu')
    && $sessionUserIsAuth
    && $independentMenuIdLoggedIn
) {
    $params['menuId'] = $independentMenuIdLoggedIn;
}

// Site own / independent menu
if ($Site->getAttribute('templatePresentation.independentMenuId')) {
    $params['menuId'] = $Site->getAttribute('templatePresentation.independentMenuId');
}

if (
    $sessionUserIsAuth
    && $Site->getAttribute('templatePresentation.independentMenuIdLoggedIn')
) {
    $params['menuId'] = $Site->getAttribute('templatePresentation.independentMenuIdLoggedIn');
}

$MegaMenu = new QUI\Menu\MegaMenu($params);

$accountPosition = $Project->getConfig('templatePresentation.settings.accountPosition');
$templateData['Account'] = null;
if ($accountPosition !== 'off' && class_exists(QUI\FrontendUsers\AccountMenu::class)) {
    $templateData['Account'] = new QUI\FrontendUsers\Controls\UserIcon([
        'Project' => $Project,
        'menuClass' => 'header-bar__account-menu'
    ]);
    $templateData['Account']->addCSSFile(__DIR__ . '/bin/css/components/navigationAccount.css');
    if ($accountPosition === 'beforeNavAction') {
        // The shared MegaMenu cache must distinguish suffixes with and without the brick area.
        $MegaMenu->setAttribute('accountBeforeNavAction', true);
    }
}

$templateData['navigationLogos'] = QUI\TemplatePresentation\NavigationLogo::getImages(
    $Project,
    $Site,
    (bool)$templateData['navInitialTransparent']
);
$templateData['LogoForTransparentNav'] = $templateData['navigationLogos']['transparent'];
$templateData['logoMaxWidth'] = max(0, (int)$Project->getConfig('templatePresentation.settings.logoWidth'));

/**
 * Language select
 */
$LangSelectControl = null;

if ($templateData['showLangSelectNav']) {
    $LangSelectControl = new QUI\Bricks\Controls\LanguageSwitches\DropDown([
        'Site' => $Site,
        'buttonShowFlag' => $templateData['showFlag'],
        'buttonText' => $templateData['showText'],
        'arrowIconCssClass' => $menuDropdownIcon
    ]);
}

$templateData['LangSelectControl'] = $LangSelectControl;

// footer variant: flat link list instead of a dropdown (a dropdown at the
// bottom of the page would open past the viewport edge)
$LangSelectFooterControl = null;

if ($templateData['showLangSelectFooter']) {
    $LangSelectFooterControl = new QUI\Bricks\Controls\LanguageSwitches\Flags([
        'Site' => $Site,
        'showFlags' => $templateData['showFlag'],
        'showText' => (bool)$templateData['showText']
    ]);
}

$templateData['LangSelectFooterControl'] = $LangSelectFooterControl;

/**
 * Breadcrumb
 */
// Resolve branch rules for the current route outside the per-site configuration cache.
$breadcrumbSettings = QUI\TemplatePresentation\BreadcrumbSettings::resolve(
    $Site,
    QUI::getRewrite()->getPath(),
    (bool)$templateData['showBreadcrumb'],
    $templateData['breadcrumbPosition'] ?? null
);
$templateData['showBreadcrumb'] = $breadcrumbSettings['visible'];
$templateData['breadcrumbPosition'] = $breadcrumbSettings['position'];

$breadcrumbAttributes = $templateData['breadcrumb'];

if (isset($breadcrumbAttributes['showTitle'])) {
    $breadcrumbAttributes['showTitle'] = $breadcrumbAttributes['showTitle'] === 'enable';
}

if (isset($breadcrumbAttributes['titleText'])) {
    $breadcrumbTitleText = json_decode($breadcrumbAttributes['titleText'], true);

    if (json_last_error() === JSON_ERROR_NONE && is_array($breadcrumbTitleText)) {
        $projectLang = $Project->getLang();
        $breadcrumbAttributes['titleText'] = $breadcrumbTitleText[$projectLang] ?? '';

        if ($breadcrumbAttributes['titleText'] === '') {
            unset($breadcrumbAttributes['titleText']);
        }
    } elseif (!$breadcrumbAttributes['titleText']) {
        unset($breadcrumbAttributes['titleText']);
    }
}

$Breadcrumb = new QUI\Controls\Breadcrumb($breadcrumbAttributes);

$templateData['BricksManager'] = $BricksManager;
$templateData['Breadcrumb'] = $Breadcrumb;
$templateData['MegaMenu'] = $MegaMenu;

/**
 * body class
 */
$bodyClass = '';
$startPage = false;

switch ($Template->getLayoutType()) {
    case 'layout/startPage':
        $bodyClass = 'start-page';
        $startPage = true;
        break;

    case 'layout/noSidebar':
        $bodyClass = 'no-sidebar';
        break;

    case 'layout/fullWidth':
        $bodyClass = 'full-width';
        break;

    case 'layout/noSidebarSmall':
        $bodyClass = 'no-sidebar-small';
        break;

    case 'layout/rightSidebar':
        $bodyClass = 'right-sidebar';
        break;

    case 'layout/leftSidebar':
        $bodyClass = 'left-sidebar';
        break;
}

$templateData['colorMode'] = QUI\TemplatePresentation\ColorMode::getSettings($Project);
$templateData['bodyClass'] = $bodyClass;
$templateData['startPage'] = $startPage;
$templateData['Site'] = $Site;

$TemplateData = new \QUI\QDOM();
$TemplateData->setAttributes($templateData);
$Template->setAttribute('TemplateData', $TemplateData);
