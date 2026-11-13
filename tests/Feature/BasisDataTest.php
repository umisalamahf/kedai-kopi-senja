<?php

namespace Tests\Feature;

use Tests\TestCase;

class BasisDataTest extends TestCase
{
    public function test_tes_memakai_database_tes(): void
    {
        $this->assertSame('kedai_kopi_senja_test', config('database.connections.mysql.database'));
    }
}