<?php

namespace controller;

use pukoframework\middleware\View;

/**
 * Class error.
 */
class error extends View
{
    /**
     * Display an HTTP error.
     *
     * #Value title Display HTTP Error
     */
    public function display()
    {
    }

    /**
     * Page not found.
     *
     * #Value title Page Not Found
     */
    public function notfound()
    {
    }

    /**
     * Website under maintenance.
     *
     * #Value title Website Under Maintenance
     */
    public function maintenance()
    {
    }
}
