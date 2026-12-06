<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Enforce plan limits
    |--------------------------------------------------------------------------
    | false = no plan / daily-post limits are checked or recorded (current mode).
    | Set ADS_ENFORCE_LIMITS=true in .env to switch the Free / Standard /
    | Premium plan limits back on – no code changes needed.
    */
    'enforce_limits' => env('ADS_ENFORCE_LIMITS', false),

];