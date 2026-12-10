<?php

namespace Tests;

use EdipoElwes\Database\Exceptions\UnknownGrammarClass;
use Illuminate\Database\Connection;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\Grammars\SqlServerGrammar;
use Mockery as m;

class DatabaseInvalidSchemaGrammarTest extends TestCase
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
        $connection->shouldReceive('getSchemaGrammar')->andReturn(new SqlServerGrammar($connection));

        $blueprint = new Blueprint($connection, 'users', function ($table) {
            $table->uuid('foo');
            $table->efficientUuid('bar');
        });

        $this->expectExceptionObject(new UnknownGrammarClass());

        $blueprint->toSql();
    }
}
