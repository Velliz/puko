<?php

/**
 * Settings for the short form of the #Permission doc tag (puko/framework 1.5.1+).
 *
 * Short form, provider and auth class taken from this file:
 *   #Permission ADMIN                 ADMIN
 *   #Permission ADMIN.EDITOR          ADMIN and EDITOR
 *   #Permission ADMIN|EDITOR          ADMIN or EDITOR
 *   #Permission ADMIN|EDITOR.AUDIT    (ADMIN or EDITOR) and AUDIT
 *   #Permission roles@ADMIN           read another data key than the one below
 *
 * The full form ignores this file:
 *   #Permission bearer@\plugins\auth\UserAuth permissions@ADMIN
 */
return [
    'provider' => 'bearer', //session, cookies, bearer or a provider class name
    'auth'     => \plugins\auth\UserAuth::class, //auth class in plugins/auth implementing \pukoframework\auth\Auth
    'key'      => 'permissions', //key in the login data that holds the user's permissions
];
