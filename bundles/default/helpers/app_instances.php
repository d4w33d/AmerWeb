<?php declare(strict_types=1);

function get_or_create_app_instance(string $uuid, bool $ping = false): AppInstance
{
    $now = db_now();
    $ip = get_remote_ip();

    if ($appInstance = get_app_instance_by_uuid($uuid)) {
        if ($ping) {
            $appInstance
                ->setPingAt(db_now())
                ->setLastIpAddress($ip)
                ->save();
        }
        return $appInstance;
    }

    return (new AppInstance())
        ->setPingAt(db_now())
        ->setLocalUuid($uuid)
        ->generateSecretToken()
        ->setInitialIpAddress($ip)
        ->setLastIpAddress($ip)
        ->save();
}
