<?php

// Entrypoint Vercel Serverless untuk Laravel 13.
// Seluruh cache & file sementara diarahkan ke /tmp karena filesystem serverless bersifat read-only.
putenv('APP_CONFIG_CACHE=/tmp/config.php');
putenv('APP_EVENTS_CACHE=/tmp/events.php');
putenv('APP_PACKAGES_CACHE=/tmp/packages.php');
putenv('APP_ROUTES_CACHE=/tmp/routes.php');
putenv('APP_SERVICES_CACHE=/tmp/services.php');
putenv('VIEW_COMPILED_PATH=/tmp/views');

if (! is_dir('/tmp/views')) {
    @mkdir('/tmp/views', 0777, true);
}

require __DIR__.'/../public/index.php';
