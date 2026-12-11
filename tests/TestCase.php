<?php

namespace Tests;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /**
     * Tests wipe their database. They run on MySQL (the slot lock needs real row locks), so refuse
     * any database whose name does not end in "_testing", e.g. with a cached config pointing elsewhere.
     */
    public function createApplication(): Application
    {
        $app = parent::createApplication();
        $connection = $app['config']->get('database.default');

        if (! str_ends_with((string) $app['config']->get("database.connections.{$connection}.database"), '_testing')) {
            throw new RuntimeException('Tests must run on the kratathai_testing database (see phpunit.xml).');
        }

        return $app;
    }
}
