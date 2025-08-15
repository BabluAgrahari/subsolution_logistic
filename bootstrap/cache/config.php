<?php return array (
  'app' => 
  array (
    'name' => 'Laravel',
    'env' => 'local',
    'debug' => true,
    'url' => 'http://localhost',
    'asset_url' => NULL,
    'timezone' => 'Asia/Kolkata',
    'locale' => 'en',
    'fallback_locale' => 'en',
    'faker_locale' => 'en_US',
    'key' => 'base64:O8UUO3eYeuLtFf7HB2rSuFrJRv31F7xponI9dbqyTDA=',
    'cipher' => 'AES-256-CBC',
    'providers' => 
    array (
      0 => 'Illuminate\\Routing\\RoutingServiceProvider',
      1 => 'Illuminate\\Auth\\AuthServiceProvider',
      2 => 'Illuminate\\Broadcasting\\BroadcastServiceProvider',
      3 => 'Illuminate\\Bus\\BusServiceProvider',
      4 => 'Illuminate\\Cache\\CacheServiceProvider',
      5 => 'Illuminate\\Foundation\\Providers\\ConsoleSupportServiceProvider',
      6 => 'Illuminate\\Cookie\\CookieServiceProvider',
      7 => 'Illuminate\\Database\\DatabaseServiceProvider',
      8 => 'Illuminate\\Encryption\\EncryptionServiceProvider',
      9 => 'Illuminate\\Filesystem\\FilesystemServiceProvider',
      10 => 'Illuminate\\Foundation\\Providers\\FoundationServiceProvider',
      11 => 'Illuminate\\Hashing\\HashServiceProvider',
      12 => 'Illuminate\\Mail\\MailServiceProvider',
      13 => 'Illuminate\\Notifications\\NotificationServiceProvider',
      14 => 'Illuminate\\Pagination\\PaginationServiceProvider',
      15 => 'Illuminate\\Pipeline\\PipelineServiceProvider',
      16 => 'Illuminate\\Queue\\QueueServiceProvider',
      17 => 'Illuminate\\Redis\\RedisServiceProvider',
      18 => 'Illuminate\\Auth\\Passwords\\PasswordResetServiceProvider',
      19 => 'Illuminate\\Session\\SessionServiceProvider',
      20 => 'Illuminate\\Translation\\TranslationServiceProvider',
      21 => 'Illuminate\\Validation\\ValidationServiceProvider',
      22 => 'Illuminate\\View\\ViewServiceProvider',
      23 => 'MongoDB\\Laravel\\MongoDBBusServiceProvider',
      24 => 'Tymon\\JWTAuth\\Providers\\LaravelServiceProvider',
      25 => 'Webklex\\IMAP\\Providers\\LaravelServiceProvider',
      26 => 'Rap2hpoutre\\LaravelLogViewer\\LaravelLogViewerServiceProvider',
      27 => 'Milon\\Barcode\\BarcodeServiceProvider',
      28 => 'Maatwebsite\\Excel\\ExcelServiceProvider',
      29 => 'Barryvdh\\DomPDF\\ServiceProvider',
      30 => 'Ixudra\\Curl\\CurlServiceProvider',
      31 => 'App\\Providers\\AppServiceProvider',
      32 => 'App\\Providers\\AuthServiceProvider',
      33 => 'App\\Providers\\EventServiceProvider',
      34 => 'App\\Providers\\RouteServiceProvider',
    ),
    'aliases' => 
    array (
      'App' => 'Illuminate\\Support\\Facades\\App',
      'Arr' => 'Illuminate\\Support\\Arr',
      'Artisan' => 'Illuminate\\Support\\Facades\\Artisan',
      'Auth' => 'Illuminate\\Support\\Facades\\Auth',
      'Blade' => 'Illuminate\\Support\\Facades\\Blade',
      'Broadcast' => 'Illuminate\\Support\\Facades\\Broadcast',
      'Bus' => 'Illuminate\\Support\\Facades\\Bus',
      'Cache' => 'Illuminate\\Support\\Facades\\Cache',
      'Config' => 'Illuminate\\Support\\Facades\\Config',
      'Cookie' => 'Illuminate\\Support\\Facades\\Cookie',
      'Crypt' => 'Illuminate\\Support\\Facades\\Crypt',
      'Date' => 'Illuminate\\Support\\Facades\\Date',
      'DB' => 'Illuminate\\Support\\Facades\\DB',
      'Eloquent' => 'Illuminate\\Database\\Eloquent\\Model',
      'Event' => 'Illuminate\\Support\\Facades\\Event',
      'File' => 'Illuminate\\Support\\Facades\\File',
      'Gate' => 'Illuminate\\Support\\Facades\\Gate',
      'Hash' => 'Illuminate\\Support\\Facades\\Hash',
      'Http' => 'Illuminate\\Support\\Facades\\Http',
      'Js' => 'Illuminate\\Support\\Js',
      'Lang' => 'Illuminate\\Support\\Facades\\Lang',
      'Log' => 'Illuminate\\Support\\Facades\\Log',
      'Mail' => 'Illuminate\\Support\\Facades\\Mail',
      'Notification' => 'Illuminate\\Support\\Facades\\Notification',
      'Password' => 'Illuminate\\Support\\Facades\\Password',
      'Queue' => 'Illuminate\\Support\\Facades\\Queue',
      'RateLimiter' => 'Illuminate\\Support\\Facades\\RateLimiter',
      'Redirect' => 'Illuminate\\Support\\Facades\\Redirect',
      'Request' => 'Illuminate\\Support\\Facades\\Request',
      'Response' => 'Illuminate\\Support\\Facades\\Response',
      'Route' => 'Illuminate\\Support\\Facades\\Route',
      'Schema' => 'Illuminate\\Support\\Facades\\Schema',
      'Session' => 'Illuminate\\Support\\Facades\\Session',
      'Storage' => 'Illuminate\\Support\\Facades\\Storage',
      'Str' => 'Illuminate\\Support\\Str',
      'URL' => 'Illuminate\\Support\\Facades\\URL',
      'Validator' => 'Illuminate\\Support\\Facades\\Validator',
      'View' => 'Illuminate\\Support\\Facades\\View',
      'DNS1D' => 'Milon\\Barcode\\Facades\\DNS1DFacade',
      'DNS2D' => 'Milon\\Barcode\\Facades\\DNS2DFacade',
      'Excel' => 'Maatwebsite\\Excel\\Facades\\Excel',
      'Client' => 'Webklex\\IMAP\\Facades\\Client',
    ),
  ),
  'auth' => 
  array (
    'defaults' => 
    array (
      'guard' => 'web',
      'passwords' => 'users',
    ),
    'guards' => 
    array (
      'web' => 
      array (
        'driver' => 'session',
        'provider' => 'users',
      ),
      'api' => 
      array (
        'driver' => 'jwt',
        'provider' => 'users',
        'hash' => false,
      ),
      'sanctum' => 
      array (
        'driver' => 'sanctum',
        'provider' => NULL,
      ),
    ),
    'providers' => 
    array (
      'users' => 
      array (
        'driver' => 'eloquent',
        'model' => 'App\\Models\\User',
      ),
    ),
    'passwords' => 
    array (
      'users' => 
      array (
        'provider' => 'users',
        'table' => 'password_resets',
        'expire' => 60,
        'throttle' => 60,
      ),
    ),
    'password_timeout' => 10800,
  ),
  'broadcasting' => 
  array (
    'default' => 'log',
    'connections' => 
    array (
      'pusher' => 
      array (
        'driver' => 'pusher',
        'key' => '',
        'secret' => '',
        'app_id' => '',
        'options' => 
        array (
          'cluster' => 'mt1',
          'useTLS' => true,
        ),
      ),
      'ably' => 
      array (
        'driver' => 'ably',
        'key' => NULL,
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'default',
      ),
      'log' => 
      array (
        'driver' => 'log',
      ),
      'null' => 
      array (
        'driver' => 'null',
      ),
    ),
  ),
  'cache' => 
  array (
    'default' => 'file',
    'stores' => 
    array (
      'apc' => 
      array (
        'driver' => 'apc',
      ),
      'array' => 
      array (
        'driver' => 'array',
        'serialize' => false,
      ),
      'database' => 
      array (
        'driver' => 'database',
        'table' => 'cache',
        'connection' => NULL,
        'lock_connection' => NULL,
      ),
      'file' => 
      array (
        'driver' => 'file',
        'path' => 'D:\\Users\\bablu\\Desktop\\project\\subslution_web\\storage\\framework/cache/data',
      ),
      'memcached' => 
      array (
        'driver' => 'memcached',
        'persistent_id' => NULL,
        'sasl' => 
        array (
          0 => NULL,
          1 => NULL,
        ),
        'options' => 
        array (
        ),
        'servers' => 
        array (
          0 => 
          array (
            'host' => '127.0.0.1',
            'port' => 11211,
            'weight' => 100,
          ),
        ),
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'cache',
        'lock_connection' => 'default',
      ),
      'dynamodb' => 
      array (
        'driver' => 'dynamodb',
        'key' => '',
        'secret' => '',
        'region' => 'us-east-1',
        'table' => 'cache',
        'endpoint' => NULL,
      ),
      'octane' => 
      array (
        'driver' => 'octane',
      ),
    ),
    'prefix' => 'laravel_cache',
  ),
  'constants' => 
  array (
    'perPage' => 10,
    'states' => 
    array (
      0 => 'meghalaya',
      1 => 'haryana',
      2 => 'maharashtra',
      3 => 'goa',
      4 => 'manipur',
      5 => 'puducherry',
      6 => 'telangana',
      7 => 'odisha',
      8 => 'rajasthan',
      9 => 'punjab',
      10 => 'uttarakhand',
      11 => 'andhra pradesh',
      12 => 'nagaland',
      13 => 'lakshadweep',
      14 => 'himachal pradesh',
      15 => 'delhi',
      16 => 'uttar pradesh',
      17 => 'andaman and nicobar islands',
      18 => 'arunachal pradesh',
      19 => 'jharkhand',
      20 => 'karnataka',
      21 => 'assam',
      22 => 'kerala',
      23 => 'jammu and kashmir',
      24 => 'gujarat',
      25 => 'chandigarh',
      26 => 'dadra and nagar haveli and daman and diu',
      27 => 'sikkim',
      28 => 'tamil nadu',
      29 => 'mizoram',
      30 => 'bihar',
      31 => 'tripura',
      32 => 'madhya pradesh',
      33 => 'chhattisgarh',
      34 => 'ladakh',
      35 => 'west Bengal',
    ),
  ),
  'cors' => 
  array (
    'paths' => 
    array (
      0 => 'api/*',
      1 => 'sanctum/csrf-cookie',
    ),
    'allowed_methods' => 
    array (
      0 => '*',
    ),
    'allowed_origins' => 
    array (
      0 => '*',
    ),
    'allowed_origins_patterns' => 
    array (
    ),
    'allowed_headers' => 
    array (
      0 => '*',
    ),
    'exposed_headers' => 
    array (
    ),
    'max_age' => 0,
    'supports_credentials' => false,
  ),
  'custom_errorlist' => 
  array (
    'error' => 
    array (
      'codeException' => 'Something went worng',
    ),
  ),
  'database' => 
  array (
    'default' => 'mongodb',
    'connections' => 
    array (
      'sqlite' => 
      array (
        'driver' => 'sqlite',
        'url' => NULL,
        'database' => 'laravel',
        'prefix' => '',
        'foreign_key_constraints' => true,
      ),
      'mysql' => 
      array (
        'driver' => 'mysql',
        'url' => NULL,
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'laravel',
        'username' => 'root',
        'password' => '',
        'unix_socket' => '',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix' => '',
        'prefix_indexes' => true,
        'strict' => true,
        'engine' => NULL,
        'options' => 
        array (
        ),
      ),
      'pgsql' => 
      array (
        'driver' => 'pgsql',
        'url' => NULL,
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'laravel',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8',
        'prefix' => '',
        'prefix_indexes' => true,
        'schema' => 'public',
        'sslmode' => 'prefer',
      ),
      'sqlsrv' => 
      array (
        'driver' => 'sqlsrv',
        'url' => NULL,
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'laravel',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8',
        'prefix' => '',
        'prefix_indexes' => true,
      ),
      'mongodb' => 
      array (
        'driver' => 'mongodb',
        'dsn' => 'mongodb://admin:82D26LJv5LRPrC@103.175.163.32:28080/?authSource=admin&readPreference=primary&directConnection=true&ssl=false',
        'database' => 'sub_express',
      ),
    ),
    'migrations' => 'migrations',
    'redis' => 
    array (
      'client' => 'phpredis',
      'options' => 
      array (
        'cluster' => 'redis',
        'prefix' => 'laravel_database_',
      ),
      'default' => 
      array (
        'url' => NULL,
        'host' => '127.0.0.1',
        'password' => NULL,
        'port' => '6379',
        'database' => '0',
      ),
      'cache' => 
      array (
        'url' => NULL,
        'host' => '127.0.0.1',
        'password' => NULL,
        'port' => '6379',
        'database' => '1',
      ),
    ),
  ),
  'dompdf' => 
  array (
    'show_warnings' => false,
    'public_path' => NULL,
    'convert_entities' => true,
    'options' => 
    array (
      'font_dir' => 'D:\\Users\\bablu\\Desktop\\project\\subslution_web\\storage\\fonts',
      'font_cache' => 'D:\\Users\\bablu\\Desktop\\project\\subslution_web\\storage\\fonts',
      'temp_dir' => 'C:\\Users\\bablu\\AppData\\Local\\Temp\\2',
      'chroot' => 'D:\\Users\\bablu\\Desktop\\project\\subslution_web',
      'allowed_protocols' => 
      array (
        'file://' => 
        array (
          'rules' => 
          array (
          ),
        ),
        'http://' => 
        array (
          'rules' => 
          array (
          ),
        ),
        'https://' => 
        array (
          'rules' => 
          array (
          ),
        ),
      ),
      'artifactPathValidation' => NULL,
      'log_output_file' => NULL,
      'enable_font_subsetting' => false,
      'pdf_backend' => 'CPDF',
      'default_media_type' => 'screen',
      'default_paper_size' => 'a4',
      'default_paper_orientation' => 'portrait',
      'default_font' => 'serif',
      'dpi' => 96,
      'enable_php' => false,
      'enable_javascript' => true,
      'enable_remote' => false,
      'allowed_remote_hosts' => NULL,
      'font_height_ratio' => 1.1,
      'enable_html5_parser' => true,
    ),
    'isRemoteEnabled' => true,
  ),
  'excel' => 
  array (
    'exports' => 
    array (
      'chunk_size' => 1000,
      'pre_calculate_formulas' => false,
      'strict_null_comparison' => false,
      'csv' => 
      array (
        'delimiter' => ',',
        'enclosure' => '"',
        'line_ending' => '
',
        'use_bom' => false,
        'include_separator_line' => false,
        'excel_compatibility' => false,
        'output_encoding' => '',
        'test_auto_detect' => true,
      ),
      'properties' => 
      array (
        'creator' => '',
        'lastModifiedBy' => '',
        'title' => '',
        'description' => '',
        'subject' => '',
        'keywords' => '',
        'category' => '',
        'manager' => '',
        'company' => '',
      ),
    ),
    'imports' => 
    array (
      'read_only' => true,
      'ignore_empty' => false,
      'heading_row' => 
      array (
        'formatter' => 'slug',
      ),
      'csv' => 
      array (
        'delimiter' => NULL,
        'enclosure' => '"',
        'escape_character' => '\\',
        'contiguous' => false,
        'input_encoding' => 'UTF-8',
      ),
      'properties' => 
      array (
        'creator' => '',
        'lastModifiedBy' => '',
        'title' => '',
        'description' => '',
        'subject' => '',
        'keywords' => '',
        'category' => '',
        'manager' => '',
        'company' => '',
      ),
    ),
    'extension_detector' => 
    array (
      'xlsx' => 'Xlsx',
      'xlsm' => 'Xlsx',
      'xltx' => 'Xlsx',
      'xltm' => 'Xlsx',
      'xls' => 'Xls',
      'xlt' => 'Xls',
      'ods' => 'Ods',
      'ots' => 'Ods',
      'slk' => 'Slk',
      'xml' => 'Xml',
      'gnumeric' => 'Gnumeric',
      'htm' => 'Html',
      'html' => 'Html',
      'csv' => 'Csv',
      'tsv' => 'Csv',
      'pdf' => 'Dompdf',
    ),
    'value_binder' => 
    array (
      'default' => 'Maatwebsite\\Excel\\DefaultValueBinder',
    ),
    'cache' => 
    array (
      'driver' => 'memory',
      'batch' => 
      array (
        'memory_limit' => 60000,
      ),
      'illuminate' => 
      array (
        'store' => NULL,
      ),
    ),
    'transactions' => 
    array (
      'handler' => 'null',
      'db' => 
      array (
        'connection' => NULL,
      ),
    ),
    'temporary_files' => 
    array (
      'local_path' => 'D:\\Users\\bablu\\Desktop\\project\\subslution_web\\storage\\framework/cache/laravel-excel',
      'remote_disk' => NULL,
      'remote_prefix' => NULL,
      'force_resync_remote' => NULL,
    ),
  ),
  'filesystems' => 
  array (
    'default' => 'local',
    'disks' => 
    array (
      'local' => 
      array (
        'driver' => 'local',
        'root' => 'D:\\Users\\bablu\\Desktop\\project\\subslution_web\\storage\\app',
      ),
      'real_public' => 
      array (
        'driver' => 'local',
        'root' => 'D:\\Users\\bablu\\Desktop\\project\\subslution_web\\public',
        'url' => 'http://localhost',
        'visibility' => 'public',
      ),
      'public' => 
      array (
        'driver' => 'local',
        'root' => 'D:\\Users\\bablu\\Desktop\\project\\subslution_web\\storage\\app/public',
        'url' => 'http://localhost/storage',
        'visibility' => 'public',
      ),
      'custom_public' => 
      array (
        'driver' => 'local',
        'root' => 'D:\\Users\\bablu\\Desktop\\project\\subslution_web\\storage\\app/public',
        'url' => 'http://localhost/b2b_shipment_bill',
        'visibility' => 'public',
      ),
      's3' => 
      array (
        'driver' => 's3',
        'key' => '',
        'secret' => '',
        'region' => 'us-east-1',
        'bucket' => '',
        'url' => NULL,
        'endpoint' => NULL,
        'use_path_style_endpoint' => false,
      ),
    ),
    'links' => 
    array (
      'D:\\Users\\bablu\\Desktop\\project\\subslution_web\\public\\storage' => 'D:\\Users\\bablu\\Desktop\\project\\subslution_web\\storage\\app/public',
    ),
  ),
  'franchisee' => 
  array (
    'domain' => 
    array (
      'globalxpress.in' => 'sales@globalxpress.in',
      'rworldcourier.com' => 'login@rworldcourier.com',
      'ship.subsolution.in1' => 'testf@gmail.com',
      'ship.translogics.in' => 'info@translogics.in',
    ),
  ),
  'global' => 
  array (
    'perPage' => 10,
    'state' => 
    array (
      0 => 'Arunachal Pradesh',
      1 => 'Assam',
      2 => 'Andhra Pradesh',
      3 => 'Bihar',
      4 => 'Chhattisgarh',
      5 => 'Goa',
      6 => 'Gujarat',
      7 => 'Haryana',
      8 => 'Himachal Pradesh',
      9 => 'Jammu and Kashmir',
      10 => 'Jharkhand',
      11 => 'Karnataka',
      12 => 'Kerala',
      13 => 'Madhya Pradesh',
      14 => 'Maharashtra',
      15 => 'Manipur',
      16 => 'Meghalaya',
      17 => 'Mizoram',
      18 => 'Nagaland',
      19 => 'Odisha',
      20 => 'Punjab',
      21 => 'Rajasthan',
      22 => 'Sikkim',
      23 => 'Tamil Nadu',
      24 => 'Telangana',
      25 => 'Tripura',
      26 => 'Uttar Pradesh',
      27 => 'Uttarakhand',
      28 => 'West Bengal',
      29 => 'Andaman and Nicobar Islands',
      30 => 'Chandigarh',
      31 => 'Dadra and Nagar Haveli',
      32 => 'Daman and Diu',
      33 => 'Lakshadweep',
      34 => 'National Capital Territory of Delhi',
      35 => 'Puducherry',
      36 => 'Delhi',
    ),
    'b2bStatus' => 
    array (
      'pending' => 'pending',
      'delivered' => 'delivered',
      'shipped' => 'shipped',
      'cancelled' => 'cancelled',
      'failed' => 'failed',
      'rto' => 'rto',
      'ofd' => 'ofd',
      'draft' => 'draft',
      'picked_up' => 'picked_up',
    ),
    'b2cStatus' => 
    array (
      'pending' => 'pending',
      'ndr' => 'ndr',
      'in_transit' => 'in_transit',
      'success' => 'accepted',
      'manifest' => 'shipped',
      'manifested' => 'shipped',
      'scheduled' => 'shipped',
      'picked_up' => 'picked_up',
      'pickup_assigned' => 'picked_up',
      'ofp' => 'picked_up',
      'in_scan_at_facility' => 'shipped',
      'departed' => 'picked_up',
      'arrived' => 'shipped',
      'bagged' => 'picked_up',
      'collected' => 'picked_up',
      'booked' => 'shipped',
      'dispatched' => 'ofd',
      'delivered' => 'delivered',
      'cancelled' => 'cancelled',
      'rto' => 'rto',
      'dto' => 'rto',
      'rto_locked' => 'rto',
      'rto_return_to_shipper' => 'rto',
      'rto_delivered' => 'rto_delivered',
      'ofd' => 'ofd',
      'fail' => 'cancelled',
      'failed' => 'cancelled',
      'draft' => 'cancelled',
      'not_picked' => 'cancelled',
      'un_delivered' => 'cancelled',
      'pickup_un-assigned' => 'other',
      'pickup_failed' => 'other',
      'reached_at_DC' => 'other',
      'delivered_self_pickup' => 'other',
      'delivered_partially' => 'other',
      'no_info' => 'other',
      'redirection' => 'other',
      'de_bagged' => 'other',
      'shipment_lost' => 'other',
      'damaged' => 'other',
      'destroyed' => 'other',
      'delayed' => 'other',
      'hold' => 'other',
      'remarks' => 'other',
      'rts' => 'other',
      'lost' => 'other',
    ),
    'b2bShipStatus' => 
    array (
      'pending' => 'pending',
      'in_transit' => 'in_transit',
      'manifest' => 'shipped',
      'manifested' => 'shipped',
      'scheduled' => 'shipped',
      'picked_up' => 'shipped',
      'dispatched' => 'ofd',
      'collected' => 'shipped',
      'delivered' => 'delivered',
      'cancelled' => 'cancelled',
      'rto' => 'rto',
      'dto' => 'rto',
      'rto_delivered' => 'rto_delivered',
      'ofd' => 'ofd',
      'fail' => 'cancelled',
      'failed' => 'cancelled',
      'draft' => 'cancelled',
      'not_picked' => 'cancelled',
    ),
    'status' => 
    array (
      0 => 'pending',
      1 => 'shipped',
      2 => 'picked_up',
      3 => 'in_transit',
      4 => 'ofd',
      5 => 'delivered',
      6 => 'rto',
      7 => 'rto_delivered',
      8 => 'cancelled',
      9 => 'ndr',
      10 => 'other',
    ),
    'b2bDraftStatus' => 
    array (
      0 => 'cancelled',
      1 => 'failed',
      2 => 'not_pickup',
    ),
    'delhiveryStatus' => 
    array (
      'in_transit' => 'In Transit',
      'pending' => 'Pending',
      'scheduled' => 'Scheduled',
      'dispatched' => 'Dispatched',
      'delivered' => 'Delivered',
      'cancelled' => 'Cancelled',
      'rto' => 'RTO',
      'dto' => 'DTO',
      'collected' => 'Collected',
      'ofd' => 'OFD',
    ),
    'smartrStatusCode' => 
    array (
      'MAN' => 'manifested',
      'CAN' => 'cancelled',
      'PKA' => 'pickup_assigned',
      'PKU' => 'pickup_un-assigned',
      'OFP' => 'ofp',
      'PKF' => 'pickup_failed',
      'PKD' => 'picked_up',
      'IND' => 'in_scan_at_facility',
      'BGD' => 'bagged',
      'BGU' => 'de_bagged',
      'DPD' => 'departed',
      'ARD' => 'arrived',
      'RDC' => 'reached_at_DC',
      'OFD' => 'ofd',
      'SUD' => 'un_delivered',
      'DDL' => 'delivered',
      'SDL' => 'delivered_self_pickup',
      'PDL' => 'delivered_partially',
      'NOI' => 'no_info',
      'RDN' => 'redirection',
      'RTL' => 'rto_locked',
      'RTS' => 'rto_return_to_shipper',
      'RTD' => 'rto_delivered',
      'LST' => 'shipment_lost',
      'DMG' => 'damaged',
      'DSD' => 'destroyed',
      'DLD' => 'delayed',
      'HLD' => 'hold',
      'NIF' => 'no_info',
      'RMK' => 'remarks',
    ),
    'inTargosStatus' => 
    array (
      221 => 'booked',
      222 => 'manifest',
      223 => 'in_transit',
      224 => 'rts',
      225 => 'rto',
      226 => 'delivered',
      227 => 'cancelled',
      228 => 'dispatched',
      229 => 'failed',
      233 => 'ndr',
      238 => 'ndr',
      234 => 'lost',
      235 => 'damaged',
    ),
    'b2cNdrStatus' => 
    array (
      0 => 'EOD-74',
      1 => 'EOD-15',
      2 => 'EOD-104',
      3 => 'EOD-43',
      4 => 'EOD-86',
      5 => 'EOD-11',
      6 => 'EOD-16',
      7 => 'EOD-69',
      8 => 'EOD-74',
      9 => 'EOD-3',
      10 => 'EOD-6',
      11 => 'ST-108',
    ),
    'bluedart' => 
    array (
      0 => 'bluedart_apex',
      1 => 'bluedart_docx',
      2 => 'bluedart_surface',
      3 => 'bluedart',
    ),
    'delhiveryDomestic' => 
    array (
      0 => 'delhivery_0.5kg_surface',
      1 => 'delhivery_0.5kg_express',
      2 => 'delhivery_1kg_surface',
      3 => 'delhivery_1kg_express',
      4 => 'delhivery_5kg_surface',
      5 => 'delhivery_5kg_express',
      6 => 'delhivery_10kg_surface',
      7 => 'delhivery_10kg_express',
      8 => 'delhivery_surface',
      9 => 'delhivery_express',
      10 => 'delhivery_without_oda',
      11 => 'delhivery_small',
    ),
    'delhivery' => 
    array (
      0 => 'delhivery',
      1 => 'Delhivery',
      2 => 'delhiveryrw',
    ),
    'smartr' => 
    array (
      0 => 'smartr_surface',
      1 => 'smartr_air',
    ),
    'intargos' => 
    array (
      0 => 'in_targos',
      1 => 'in_targos_delhivery_surface_0.5kg',
      2 => 'in_targos_bluedart-dartplus',
      3 => 'in_targos_dtdc_surface_0.5kg',
      4 => 'in_targos_dtdc_air_0.5kg',
      5 => 'in_targos_ecomexpress_1kg',
      6 => 'in_targos_ecomexpress_0.5kg',
      7 => 'in_targos_dtdc_priority_0.5x',
      8 => 'in_targos_dtdc_premium_0.5v',
      9 => 'in_targos_dtdc_priority_5x',
      10 => 'in_targos_dtdc_premium_5v',
      11 => 'in_targos_dtdc_ground_xpress_3d',
      12 => 'in_targos_dtdc_surface_10kg',
    ),
    'express' => 
    array (
      0 => 'delhivery_0.5kg_express',
      1 => 'delhivery_1kg_express',
      2 => 'delhivery_5kg_express',
      3 => 'delhivery_10kg_express',
      4 => 'delhivery_express',
    ),
    'surface' => 
    array (
      0 => 'delhivery_0.5kg_surface',
      1 => 'delhivery_1kg_surface',
      2 => 'delhivery_5kg_surface',
      3 => 'delhivery_10kg_surface',
      4 => 'delhivery_surface',
    ),
    'parentCourier' => 
    array (
      0 => 'delhivery',
      1 => 'delhivery_small',
      2 => 'bluedart',
    ),
    'eshipz' => 
    array (
      0 => 'bluedart_b2c_air',
      1 => 'bluedart_b2c_surface',
    ),
    'paymentGatway' => 
    array (
      0 => 'website_duniya',
    ),
    'skipCourier' => 
    array (
      0 => 'bluedart_b2c_air',
      1 => 'bluedart_b2c_surface',
    ),
    'parcelx_courire' => 
    array (
      0 => 'pxDTDC',
      1 => 'pxBluedart',
      2 => 'pxDelhivery',
      3 => 'pxEcomExpress',
      4 => 'pxEkart',
      5 => 'pxXPressBees',
      6 => 'pxShadowfax',
      7 => 'pxEkart B2B',
      8 => 'pxDelhivery B2B 6CFT',
      9 => 'pxGati',
    ),
    'insurance_charges' => 
    array (
      0 => 
      array (
        'from_amount' => 0,
        'to_amount' => 50000,
        'charge' => 100,
        'charge_type' => 'flat',
        'type' => 'insurance',
        'inc_type' => 1,
        'status' => 1,
      ),
      1 => 
      array (
        'from_amount' => 50001,
        'to_amount' => 5000000,
        'charge' => 0.1,
        'charge_type' => 'persantage',
        'type' => 'insurance',
        'inc_type' => 1,
        'status' => 1,
      ),
      2 => 
      array (
        'from_amount' => 0,
        'to_amount' => 50000,
        'charge' => 200,
        'charge_type' => 'flat',
        'type' => 'insurance',
        'inc_type' => 0,
        'status' => 1,
      ),
      3 => 
      array (
        'from_amount' => 50001,
        'to_amount' => 5000000,
        'charge' => 0.6,
        'charge_type' => 'persantage',
        'type' => 'insurance',
        'inc_type' => 0,
        'status' => 1,
      ),
    ),
    'other_charges' => 
    array (
      0 => 
      array (
        'min_kg' => 0,
        'max_kg' => 50,
        'charge' => 50,
        'charge_type' => 'flat',
        'type' => 'other-charges',
        'status' => 1,
        'other_type' => 'First Mile Charges',
      ),
      1 => 
      array (
        'min_kg' => 51,
        'max_kg' => 50000,
        'charge' => 1.2,
        'charge_type' => 'persantage',
        'type' => 'other-charges',
        'status' => 1,
        'other_type' => 'First Mile Charges',
      ),
      2 => 
      array (
        'min_kg' => 0,
        'max_kg' => 150,
        'charge' => 550,
        'charge_type' => 'flat',
        'type' => 'other-charges',
        'status' => 1,
        'other_type' => 'oda',
      ),
      3 => 
      array (
        'min_kg' => 151,
        'max_kg' => 500000,
        'charge' => 4,
        'charge_type' => 'persantage',
        'type' => 'other-charges',
        'status' => 1,
        'other_type' => 'oda',
      ),
      4 => 
      array (
        'min_kg' => 0,
        'max_kg' => 20,
        'charge' => 110,
        'charge_type' => 'flat',
        'type' => 'other-charges',
        'status' => 1,
        'other_type' => 'Other Charge',
      ),
      5 => 
      array (
        'min_kg' => 21,
        'max_kg' => 500000,
        'charge' => 5.3,
        'charge_type' => 'persantage',
        'type' => 'other-charges',
        'status' => 1,
        'other_type' => 'Other Charge',
      ),
    ),
    'api_ids' => 
    array (
      0 => '65181c4d47aa3637aa75f0b2',
    ),
    'package_ids' => 
    array (
      0 => '6614e8e4d976e3156e777e22',
    ),
    'agreement' => 
    array (
      'b2b' => 
      array (
        'docket' => 100,
        'fsc' => 20,
      ),
      'b2c' => 
      array (
        'docket' => 22,
        'fsc' => 5,
      ),
    ),
  ),
  'hashing' => 
  array (
    'driver' => 'bcrypt',
    'bcrypt' => 
    array (
      'rounds' => 10,
    ),
    'argon' => 
    array (
      'memory' => 1024,
      'threads' => 2,
      'time' => 2,
    ),
  ),
  'imap' => 
  array (
    'default' => 'default',
    'date_format' => 'd-M-Y',
    'accounts' => 
    array (
      'default' => 
      array (
        'host' => 'localhost',
        'port' => 993,
        'protocol' => 'imap',
        'encryption' => 'ssl',
        'validate_cert' => true,
        'username' => 'root@example.com',
        'password' => '',
        'authentication' => NULL,
        'proxy' => 
        array (
          'socket' => NULL,
          'request_fulluri' => false,
          'username' => NULL,
          'password' => NULL,
        ),
        'timeout' => 30,
        'extensions' => 
        array (
        ),
      ),
    ),
    'options' => 
    array (
      'delimiter' => '/',
      'fetch' => 2,
      'sequence' => 1,
      'fetch_body' => true,
      'fetch_flags' => true,
      'soft_fail' => false,
      'rfc822' => true,
      'debug' => false,
      'uid_cache' => true,
      'boundary' => '/boundary=(.*?(?=;)|(.*))/i',
      'message_key' => 'list',
      'fetch_order' => 'asc',
      'dispositions' => 
      array (
        0 => 'attachment',
        1 => 'inline',
      ),
      'common_folders' => 
      array (
        'root' => 'INBOX',
        'junk' => 'INBOX/Junk',
        'draft' => 'INBOX/Drafts',
        'sent' => 'INBOX/Sent',
        'trash' => 'INBOX/Trash',
      ),
      'decoder' => 
      array (
        'message' => 'utf-8',
        'attachment' => 'utf-8',
      ),
      'open' => 
      array (
      ),
    ),
    'flags' => 
    array (
      0 => 'recent',
      1 => 'flagged',
      2 => 'answered',
      3 => 'deleted',
      4 => 'seen',
      5 => 'draft',
    ),
    'events' => 
    array (
      'message' => 
      array (
        'new' => 'Webklex\\IMAP\\Events\\MessageNewEvent',
        'moved' => 'Webklex\\IMAP\\Events\\MessageMovedEvent',
        'copied' => 'Webklex\\IMAP\\Events\\MessageCopiedEvent',
        'deleted' => 'Webklex\\IMAP\\Events\\MessageDeletedEvent',
        'restored' => 'Webklex\\IMAP\\Events\\MessageRestoredEvent',
      ),
      'folder' => 
      array (
        'new' => 'Webklex\\IMAP\\Events\\FolderNewEvent',
        'moved' => 'Webklex\\IMAP\\Events\\FolderMovedEvent',
        'deleted' => 'Webklex\\IMAP\\Events\\FolderDeletedEvent',
      ),
      'flag' => 
      array (
        'new' => 'Webklex\\IMAP\\Events\\FlagNewEvent',
        'deleted' => 'Webklex\\IMAP\\Events\\FlagDeletedEvent',
      ),
    ),
    'masks' => 
    array (
      'message' => 'Webklex\\PHPIMAP\\Support\\Masks\\MessageMask',
      'attachment' => 'Webklex\\PHPIMAP\\Support\\Masks\\AttachmentMask',
    ),
  ),
  'jwt' => 
  array (
    'secret' => NULL,
    'keys' => 
    array (
      'public' => NULL,
      'private' => NULL,
      'passphrase' => NULL,
    ),
    'ttl' => 525600,
    'refresh_ttl' => 20160,
    'algo' => 'HS256',
    'required_claims' => 
    array (
      0 => 'iss',
      1 => 'iat',
      2 => 'exp',
      3 => 'nbf',
      4 => 'sub',
      5 => 'jti',
    ),
    'persistent_claims' => 
    array (
    ),
    'lock_subject' => true,
    'leeway' => 0,
    'blacklist_enabled' => true,
    'blacklist_grace_period' => 0,
    'decrypt_cookies' => false,
    'providers' => 
    array (
      'jwt' => 'Tymon\\JWTAuth\\Providers\\JWT\\Lcobucci',
      'auth' => 'Tymon\\JWTAuth\\Providers\\Auth\\Illuminate',
      'storage' => 'Tymon\\JWTAuth\\Providers\\Storage\\Illuminate',
    ),
  ),
  'logging' => 
  array (
    'default' => 'stack',
    'deprecations' => NULL,
    'channels' => 
    array (
      'custom' => 
      array (
        'driver' => 'daily',
        'path' => 'D:\\Users\\bablu\\Desktop\\project\\subslution_web\\storage\\logs/logs.log',
        'level' => 'debug',
        'days' => 60,
      ),
      'stack' => 
      array (
        'driver' => 'stack',
        'channels' => 
        array (
          0 => 'single',
        ),
        'ignore_exceptions' => false,
      ),
      'single' => 
      array (
        'driver' => 'single',
        'path' => 'D:\\Users\\bablu\\Desktop\\project\\subslution_web\\storage\\logs/laravel.log',
        'level' => 'debug',
      ),
      'daily' => 
      array (
        'driver' => 'daily',
        'path' => 'D:\\Users\\bablu\\Desktop\\project\\subslution_web\\storage\\logs/laravel.log',
        'level' => 'debug',
        'days' => 14,
      ),
      'slack' => 
      array (
        'driver' => 'slack',
        'url' => NULL,
        'username' => 'Laravel Log',
        'emoji' => ':boom:',
        'level' => 'debug',
      ),
      'papertrail' => 
      array (
        'driver' => 'monolog',
        'level' => 'debug',
        'handler' => 'Monolog\\Handler\\SyslogUdpHandler',
        'handler_with' => 
        array (
          'host' => NULL,
          'port' => NULL,
        ),
      ),
      'stderr' => 
      array (
        'driver' => 'monolog',
        'level' => 'debug',
        'handler' => 'Monolog\\Handler\\StreamHandler',
        'formatter' => NULL,
        'with' => 
        array (
          'stream' => 'php://stderr',
        ),
      ),
      'syslog' => 
      array (
        'driver' => 'syslog',
        'level' => 'debug',
      ),
      'errorlog' => 
      array (
        'driver' => 'errorlog',
        'level' => 'debug',
      ),
      'null' => 
      array (
        'driver' => 'monolog',
        'handler' => 'Monolog\\Handler\\NullHandler',
      ),
      'emergency' => 
      array (
        'path' => 'D:\\Users\\bablu\\Desktop\\project\\subslution_web\\storage\\logs/laravel.log',
      ),
    ),
  ),
  'mail' => 
  array (
    'default' => 'smtp',
    'mailers' => 
    array (
      'smtp' => 
      array (
        'transport' => 'smtp',
        'host' => 'mailhog',
        'port' => '1025',
        'encryption' => NULL,
        'username' => NULL,
        'password' => NULL,
        'timeout' => NULL,
        'auth_mode' => NULL,
      ),
      'ses' => 
      array (
        'transport' => 'ses',
      ),
      'mailgun' => 
      array (
        'transport' => 'mailgun',
      ),
      'postmark' => 
      array (
        'transport' => 'postmark',
      ),
      'sendmail' => 
      array (
        'transport' => 'sendmail',
        'path' => '/usr/sbin/sendmail -bs',
      ),
      'log' => 
      array (
        'transport' => 'log',
        'channel' => NULL,
      ),
      'array' => 
      array (
        'transport' => 'array',
      ),
      'failover' => 
      array (
        'transport' => 'failover',
        'mailers' => 
        array (
          0 => 'smtp',
          1 => 'log',
        ),
      ),
    ),
    'from' => 
    array (
      'address' => NULL,
      'name' => 'Laravel',
    ),
    'markdown' => 
    array (
      'theme' => 'default',
      'paths' => 
      array (
        0 => 'D:\\Users\\bablu\\Desktop\\project\\subslution_web\\resources\\views/vendor/mail',
      ),
    ),
    'stream' => 
    array (
      'ssl' => 
      array (
        'allow_self_signed' => true,
        'verify_peer' => false,
        'verify_peer_name' => false,
      ),
    ),
  ),
  'queue' => 
  array (
    'default' => 'sync',
    'connections' => 
    array (
      'sync' => 
      array (
        'driver' => 'sync',
      ),
      'database' => 
      array (
        'driver' => 'database',
        'table' => 'jobs',
        'queue' => 'default',
        'retry_after' => 90,
        'after_commit' => false,
      ),
      'beanstalkd' => 
      array (
        'driver' => 'beanstalkd',
        'host' => 'localhost',
        'queue' => 'default',
        'retry_after' => 90,
        'block_for' => 0,
        'after_commit' => false,
      ),
      'sqs' => 
      array (
        'driver' => 'sqs',
        'key' => '',
        'secret' => '',
        'prefix' => 'https://sqs.us-east-1.amazonaws.com/your-account-id',
        'queue' => 'default',
        'suffix' => NULL,
        'region' => 'us-east-1',
        'after_commit' => false,
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'default',
        'queue' => 'default',
        'retry_after' => 90,
        'block_for' => NULL,
        'after_commit' => false,
      ),
    ),
    'failed' => 
    array (
      'driver' => 'database-uuids',
      'database' => 'mongodb',
      'table' => 'failed_jobs',
    ),
  ),
  'sanctum' => 
  array (
    'stateful' => 
    array (
      0 => 'localhost',
      1 => 'localhost:3000',
      2 => '127.0.0.1',
      3 => '127.0.0.1:8000',
      4 => '::1',
      5 => 'localhost',
    ),
    'guard' => 
    array (
      0 => 'web',
    ),
    'expiration' => NULL,
    'token_prefix' => '',
    'middleware' => 
    array (
      'verify_csrf_token' => 'App\\Http\\Middleware\\VerifyCsrfToken',
      'encrypt_cookies' => 'App\\Http\\Middleware\\EncryptCookies',
    ),
  ),
  'services' => 
  array (
    'mailgun' => 
    array (
      'domain' => NULL,
      'secret' => NULL,
      'endpoint' => 'api.mailgun.net',
    ),
    'postmark' => 
    array (
      'token' => NULL,
    ),
    'ses' => 
    array (
      'key' => '',
      'secret' => '',
      'region' => 'us-east-1',
    ),
  ),
  'session' => 
  array (
    'driver' => 'file',
    'lifetime' => '120',
    'expire_on_close' => false,
    'encrypt' => false,
    'files' => 'D:\\Users\\bablu\\Desktop\\project\\subslution_web\\storage\\framework/sessions',
    'connection' => NULL,
    'table' => 'sessions',
    'store' => NULL,
    'lottery' => 
    array (
      0 => 2,
      1 => 100,
    ),
    'cookie' => 'laravel_session',
    'path' => '/',
    'domain' => NULL,
    'secure' => NULL,
    'http_only' => true,
    'same_site' => 'lax',
  ),
  'view' => 
  array (
    'paths' => 
    array (
      0 => 'D:\\Users\\bablu\\Desktop\\project\\subslution_web\\resources\\views',
    ),
    'compiled' => 'D:\\Users\\bablu\\Desktop\\project\\subslution_web\\storage\\framework\\views',
  ),
  'flare' => 
  array (
    'key' => NULL,
    'flare_middleware' => 
    array (
      0 => 'Spatie\\FlareClient\\FlareMiddleware\\RemoveRequestIp',
      1 => 'Spatie\\FlareClient\\FlareMiddleware\\AddGitInformation',
      2 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddNotifierName',
      3 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddEnvironmentInformation',
      4 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddExceptionInformation',
      5 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddDumps',
      'Spatie\\LaravelIgnition\\FlareMiddleware\\AddLogs' => 
      array (
        'maximum_number_of_collected_logs' => 200,
      ),
      'Spatie\\LaravelIgnition\\FlareMiddleware\\AddQueries' => 
      array (
        'maximum_number_of_collected_queries' => 200,
        'report_query_bindings' => true,
      ),
      'Spatie\\LaravelIgnition\\FlareMiddleware\\AddJobs' => 
      array (
        'max_chained_job_reporting_depth' => 5,
      ),
      6 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddContext',
      7 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddExceptionHandledStatus',
      'Spatie\\FlareClient\\FlareMiddleware\\CensorRequestBodyFields' => 
      array (
        'censor_fields' => 
        array (
          0 => 'password',
          1 => 'password_confirmation',
        ),
      ),
      'Spatie\\FlareClient\\FlareMiddleware\\CensorRequestHeaders' => 
      array (
        'headers' => 
        array (
          0 => 'API-KEY',
          1 => 'Authorization',
          2 => 'Cookie',
          3 => 'Set-Cookie',
          4 => 'X-CSRF-TOKEN',
          5 => 'X-XSRF-TOKEN',
        ),
      ),
    ),
    'send_logs_as_events' => true,
  ),
  'ignition' => 
  array (
    'editor' => 'phpstorm',
    'theme' => 'auto',
    'enable_share_button' => true,
    'register_commands' => false,
    'solution_providers' => 
    array (
      0 => 'Spatie\\Ignition\\Solutions\\SolutionProviders\\BadMethodCallSolutionProvider',
      1 => 'Spatie\\Ignition\\Solutions\\SolutionProviders\\MergeConflictSolutionProvider',
      2 => 'Spatie\\Ignition\\Solutions\\SolutionProviders\\UndefinedPropertySolutionProvider',
      3 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\IncorrectValetDbCredentialsSolutionProvider',
      4 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingAppKeySolutionProvider',
      5 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\DefaultDbNameSolutionProvider',
      6 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\TableNotFoundSolutionProvider',
      7 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingImportSolutionProvider',
      8 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\InvalidRouteActionSolutionProvider',
      9 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\ViewNotFoundSolutionProvider',
      10 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\RunningLaravelDuskInProductionProvider',
      11 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingColumnSolutionProvider',
      12 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\UnknownValidationSolutionProvider',
      13 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingMixManifestSolutionProvider',
      14 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingViteManifestSolutionProvider',
      15 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingLivewireComponentSolutionProvider',
      16 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\UndefinedViewVariableSolutionProvider',
      17 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\GenericLaravelExceptionSolutionProvider',
      18 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\OpenAiSolutionProvider',
      19 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\SailNetworkSolutionProvider',
      20 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\UnknownMysql8CollationSolutionProvider',
      21 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\UnknownMariadbCollationSolutionProvider',
    ),
    'ignored_solution_providers' => 
    array (
    ),
    'enable_runnable_solutions' => NULL,
    'remote_sites_path' => 'D:\\Users\\bablu\\Desktop\\project\\subslution_web',
    'local_sites_path' => '',
    'housekeeping_endpoint_prefix' => '_ignition',
    'settings_file_path' => '',
    'recorders' => 
    array (
      0 => 'Spatie\\LaravelIgnition\\Recorders\\DumpRecorder\\DumpRecorder',
      1 => 'Spatie\\LaravelIgnition\\Recorders\\JobRecorder\\JobRecorder',
      2 => 'Spatie\\LaravelIgnition\\Recorders\\LogRecorder\\LogRecorder',
      3 => 'Spatie\\LaravelIgnition\\Recorders\\QueryRecorder\\QueryRecorder',
    ),
    'open_ai_key' => NULL,
    'with_stack_frame_arguments' => true,
    'argument_reducers' => 
    array (
      0 => 'Spatie\\Backtrace\\Arguments\\Reducers\\BaseTypeArgumentReducer',
      1 => 'Spatie\\Backtrace\\Arguments\\Reducers\\ArrayArgumentReducer',
      2 => 'Spatie\\Backtrace\\Arguments\\Reducers\\StdClassArgumentReducer',
      3 => 'Spatie\\Backtrace\\Arguments\\Reducers\\EnumArgumentReducer',
      4 => 'Spatie\\Backtrace\\Arguments\\Reducers\\ClosureArgumentReducer',
      5 => 'Spatie\\Backtrace\\Arguments\\Reducers\\DateTimeArgumentReducer',
      6 => 'Spatie\\Backtrace\\Arguments\\Reducers\\DateTimeZoneArgumentReducer',
      7 => 'Spatie\\Backtrace\\Arguments\\Reducers\\SymphonyRequestArgumentReducer',
      8 => 'Spatie\\LaravelIgnition\\ArgumentReducers\\ModelArgumentReducer',
      9 => 'Spatie\\LaravelIgnition\\ArgumentReducers\\CollectionArgumentReducer',
      10 => 'Spatie\\Backtrace\\Arguments\\Reducers\\StringableArgumentReducer',
    ),
  ),
  'queue-monitor' => 
  array (
    'table' => 'queue_monitor',
    'model' => 'violetshih\\MongoQueueMonitor\\Models\\MongoMonitorQueueModel',
    'ui' => 
    array (
      'per_page' => 35,
      'show_custom_data' => false,
      'allow_deletion' => true,
      'allow_purge' => true,
      'show_metrics' => true,
      'metrics_time_frame' => 14,
    ),
  ),
  'tinker' => 
  array (
    'commands' => 
    array (
    ),
    'alias' => 
    array (
    ),
    'dont_alias' => 
    array (
      0 => 'App\\Nova',
    ),
  ),
);
