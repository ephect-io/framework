<?php

namespace Ephect\Modules\Forms\Services;

use DateTime;
use Ephect\Framework\Utils\File;
use Ephect\Modules\Forms\Components\ChildrenInterface;

class StyleService implements StyleServiceInterface
{
    public function __construct(private readonly ChildrenInterface $children)
    {
    }

    public function canRefresh(): bool
    {
        return $this->children->mustRefresh();
    }

    public function canRender(): bool
    {
        return $this->children->mustRender();
    }

    public function isPending(): bool
    {
        return file_exists(\Constants::BUILD_DIR . $this->children->getName() . '.pending' . \Constants::TXT_EXTENSION);
    }

    public function markAsPending(): void
    {
        $date = new DateTime();
        $timestamp = $date->getTimestamp();
        $pendingTxt = \Constants::BUILD_DIR . $this->children->getName() . '.pending' . \Constants::TXT_EXTENSION;
        File::safeWrite($pendingTxt, "const time = $timestamp");
    }

    public function storeStyle(string $style): void
    {
        $name = $this->children->getName();
        $finalStyle = \Constants::DOCUMENT_ROOT . $name . DIRECTORY_SEPARATOR . $name . \Constants::CSS_EXTENSION;
        File::safeWrite($finalStyle, $style);
    }
}
