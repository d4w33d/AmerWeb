<?php declare(strict_types=1);

register_domain_route_filter(cfg('@domains.native_app'));

route('/.well-known/assetlinks.json', function(): void
{
    json([
        [
            'relation' => [
                'delegate_permission/common.handle_all_urls',
                'delegate_permission/common.get_login_creds',
            ],
            'target' => [
                'namespace' => 'android_app',
                'package_name' => 'com.pointless.amer',
                'sha256_cert_fingerprints' => [
                    '9A:22:42:7F:A3:6A:82:11:F6:DF:BA:7A:3D:48:4C:7B:05:60:1D:50:E2:BE:13:A0:2A:EC:49:16:66:64:EC:4B',
                    'BD:C1:F4:1E:14:0E:F0:BF:C6:BB:5B:05:43:09:AD:B5:F5:BA:94:70:CF:0F:2D:3F:6E:5A:3B:70:61:68:7B:04',
                    '42:16:D0:CB:9C:5E:FF:D8:2B:A4:B2:34:86:E6:0D:0F:20:09:1D:64:74:FA:F2:82:24:A3:67:54:BC:7A:15:64',
                ],
            ],
        ],
    ]);
});

route([ '/', '/<path*>' ], function(?string $path = null): void
{
    die('Amer');
});

clear_route_filters();
