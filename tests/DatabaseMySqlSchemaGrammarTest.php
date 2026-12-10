<?php

namespace Tests;

use Illuminate\Database\Connection;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\Grammars\MySqlGrammar;
use Mockery as m;

class DatabaseMySqlSchemaGrammarTest extends TestCase
{
    public function tearDown(): void
    {
        m::close();

        parent::tearDown();
    }

    public function testAddingUuid()
    {
        $connection = m::mock(Connection::class);
        $connection->shouldReceive('getTablePrefix')->andReturn('');
        $connection->shouldReceive('getSchemaGrammar')->andReturn(new MySqlGrammar($connection));

        $blueprint = new Blueprint($connection, 'users', function ($table) {
            $table->uuid('foo');
            $table->efficientUuid('bar');
        });

        $this->assertEquals(
            ['alter table `users` add `foo` char(36) not null', 'alter table `users` add `bar` binary(16) not null'],
            $blueprint->toSql()
        );
    }
}
