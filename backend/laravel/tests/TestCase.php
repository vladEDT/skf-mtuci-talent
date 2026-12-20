<?php

namespace Tests;

use Illuminate\Foundation\Application;

abstract class TestCase extends \Illuminate\Foundation\Testing\TestCase
{
    public function createApplication(): Application
    {
        $app = parent::createApplication();
        $app['config']->set([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'cache.default' => 'array',
            'mail.default' => 'array',
        ]);

        $app['db']->connection()->getPdo()->sqliteCreateFunction('lower', fn ($s) => mb_strtolower($s ?? ''), 1);

        return $app;
    }
}
