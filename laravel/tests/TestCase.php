<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * @return void
     */
    private function checkDb(): void
    {
        if(config('database.default')!='mysql' || !str_ends_with(config('database.connections.mysql.database'),'_test')) {
            throw new \RuntimeException('Use a separate MySQL test database.');
        }
    }

    /**
     * @return void
     */
    protected function beforeRefreshingDatabase() { $this->checkDb(); }

    /**
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->checkDb();
    }
}
