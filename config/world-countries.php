<?php

return [

  /*
  |--------------------------------------------------------------------------
  | Cache Collection Results
  |--------------------------------------------------------------------------
  |
  | When enabled, countriesCollection() and regionsCollection() will cache
  | their results using Laravel's cache store for the configured TTL.
  |
  | Disabled by default. The core oc/world-countries singleton already keeps
  | data in memory for the lifetime of the request. Enable this only when
  | you have a working cache store configured (file, redis, etc.).
  |
  */

  'cache' => false,

  /*
  |--------------------------------------------------------------------------
  | Cache TTL (seconds)
  |--------------------------------------------------------------------------
  */

  'cache_ttl' => 86400,

];
