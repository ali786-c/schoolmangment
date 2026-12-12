<?php

namespace App\Services\Installer;

use Illuminate\Support\Facades\File;

/**
 * Single source of truth for "has a purchase key been validated on this
 * install". Written once by InstallController::validateInput() after a
 * successful Codeniche domain-register check; read from anywhere that needs
 * to gate functionality on license state (see purchase_code_is_valid()).
 */
class PurchaseKeyState
{
    private static function path(): string
    {
        return storage_path('app/purchase_key.json');
    }

    public static function isValid(): bool
    {
        if (! File::exists(self::path())) {
            return false;
        }

        $data = json_decode(File::get(self::path()), true);

        return is_array($data) && ! empty($data['purchase_key']);
    }

    /**
     * @return array{purchase_key:string,username:string,validated_at:string,domain:string}|null
     */
    public static function data(): ?array
    {
        if (! self::isValid()) {
            return null;
        }

        return json_decode(File::get(self::path()), true);
    }
}
