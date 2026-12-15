<?php

namespace controller;

use plugins\elements\pukocms\pukocms;
use pukoframework\middleware\View;

/**
 * Welcome page.
 *
 * #Master master.html
 * #Value title Hello World
 */
class welcome extends View
{
    /**
     * Home page, or the PukoCMS client when CMS_MODE is on.
     *
     * #Value title Welcome
     */
    public function welcome()
    {
        if ($this->GetAppConstant('CMS_MODE') === true) {
            $data = [];

            return [
                'pukocms' => new pukocms('client', $data),
            ];
        }
    }
}
