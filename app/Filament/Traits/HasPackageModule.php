<?php

namespace App\Filament\Traits;

trait HasPackageModule
{
    /**
     * Navigation'da gösterilmesi gerekiyor mu?
     * Tenant'ın paketine göre kontrol eder
     */
    public static function shouldRegisterNavigation(): bool
    {
        // Eğer packageModule tanımlı değilse, her zaman göster
        if (!isset(static::$packageModule) || static::$packageModule === null) {
            return true;
        }

        return tenant()?->hasModule(static::$packageModule) ?? false;
    }

    /**
     * Kullanıcı bu resource'a erişebilir mi?
     */
    public static function canAccess(): bool
    {
        return static::shouldRegisterNavigation() && parent::canAccess();
    }
}
