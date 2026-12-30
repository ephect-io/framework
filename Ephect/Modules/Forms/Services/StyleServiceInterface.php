<?php

namespace Ephect\Modules\Forms\Services;

interface StyleServiceInterface
{
    public function canRender(): bool;

    public function isPending(): bool;

    public function markAsPending(): void;

    public function storeStyle(string $style): void;
}
