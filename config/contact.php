<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Contact form notification recipients
    |--------------------------------------------------------------------------
    |
    | Comma-separated list in CONTACT_NOTIFICATION_RECIPIENTS, or defaults below.
    |
    */

    'notification_recipients' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env(
            'CONTACT_NOTIFICATION_RECIPIENTS',
            'ravirajsinh.m.gohil@gmail.com,parmarjigardhirajlal@gmail.com'
        ))
    ))),

];
