<?php

return [

    'default' => 'reverb',

    'servers' => [

        'reverb' => [
            'host' => '0.0.0.0',
            'port' => 6010,
            'hostname' => 'ridemai.com.fj',
            'options' => [
                'tls' => [
                    'local_cert' => '',
                    'local_pk' => '',
                    'verify_peer' => false,
                ],
            ],
            'max_request_size' => 10000,
            'scaling' => [
                'enabled' => false,
                'channel' => 'reverb',
                'server' => [
                    'url' => null,
                    'host' => '127.0.0.1',
                    'port' => 6379,
                    'username' => null,
                    'password' => null,
                    'database' => '0',
                ],
            ],
            'pulse_ingest_interval' => 15,
            'telescope_ingest_interval' => 15,
        ],

    ],

    'apps' => [

        'provider' => 'config',

        'apps' => [
            [
                'key' => 'ridemai_key',
                'secret' => 'ridemai_secret',
                'app_id' => 'drivemond',
                'options' => [
                    'host' => 'ridemai.com.fj',
                    'port' => 6010,
                    'scheme' => 'http',
                    'useTLS' => false,
                ],
                'allowed_origins' => ['*'],
                'ping_interval' => 60,
                'max_message_size' => 10000,
            ],
        ],

    ],

];
