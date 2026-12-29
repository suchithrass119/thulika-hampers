<?php

return [

    /*
    | Strict-Transport-Security lifetime in seconds. Keep 0 until HTTPS has been
    | verified on the live domain: browsers remember this and cannot be told to
    | forget it. See docs/PRODUCTION-SECURITY.md.
    */

    'hsts_max_age' => (int) env('SECURITY_HSTS_MAX_AGE', 0),

];
