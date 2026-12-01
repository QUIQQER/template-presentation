<?php

declare(strict_types=1);

namespace QUI\TemplatePresentation;

use QUI\Interfaces\Projects\Site;

final class BreadcrumbSettings
{
    /**
     * @param array<int, Site> $path Current rewrite path, including the requested page.
     * @return array{visible: bool, position: string}
     */
    public static function resolve(Site $Site, array $path, bool $layoutDefault, mixed $projectPosition): array
    {
        $visible = $layoutDefault;
        $position = $projectPosition === 'afterHeader' ? 'afterHeader' : 'afterMenu';

        // Linked pages inherit along the same route as the breadcrumb control.
        $Current = array_pop($path);
        if (
            $Current === null
            || $Current->getId() !== $Site->getId()
            || $Current->getProject() !== $Site->getProject()
        ) {
            $path = $Site->getParents();
        }

        $path[] = $Site;
        $last = array_key_last($path);

        foreach ($path as $index => $Page) {
            $visibility = $Page->getAttribute('templatePresentation.breadcrumb.visibility');
            $visible = match ($visibility) {
                'showBranch' => true,
                'hideBranch' => false,
                'showDescendants' => $index !== $last,
                'show' => $index === $last || $visible,
                default => $visible
            };

            $pagePosition = $Page->getAttribute('templatePresentation.breadcrumb.position');
            if (in_array($pagePosition, ['afterMenu', 'afterHeader'], true)) {
                $position = $pagePosition;
            }
        }

        return ['visible' => $visible, 'position' => $position];
    }
}
