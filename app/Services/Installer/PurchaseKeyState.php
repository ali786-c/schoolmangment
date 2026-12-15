<?php

namespace App\Services\Installer;

/**
 * Purchase code verification is intentionally not part of this build.
 * It will be added before the CodeCanyon submission.
 */
class PurchaseKeyState
{
    public static function isValid(): bool
    {
        return true;
    }
}
