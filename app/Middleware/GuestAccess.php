
<?php

class GuestAccess
{
    const FREE_SCAN_LIMIT = 3;

    public static function isGuest()
    {
        return empty($_SESSION['user_id']);
    }

    public static function remainingScans()
    {
        if (!self::isGuest()) {
            return -1;
        }

        return max(
            0,
            self::FREE_SCAN_LIMIT - (int)($_SESSION['guest_scans'] ?? 0)
        );
    }

    public static function canScan()
    {
        return !self::isGuest() || self::remainingScans() > 0;
    }

    public static function recordScan()
    {
        if (!self::isGuest()) {
            return true;
        }

        if (!self::canScan()) {
            return false;
        }

        $_SESSION['guest_scans'] =
            (int)($_SESSION['guest_scans'] ?? 0) + 1;

        return true;
    }
}
