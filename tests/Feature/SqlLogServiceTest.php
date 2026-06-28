<?php

namespace Tests\Feature;

use App\Models\Cidade;
use App\Models\SystemSqlLog;
use App\Models\Uf;
use App\Services\SqlLogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use ReflectionClass;
use Tests\TestCase;

class SqlLogServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\UfSeeder::class);

        $ref = new ReflectionClass(SqlLogService::class);

        $prop = $ref->getProperty('isLogging');
        $prop->setAccessible(true);
        $prop->setValue(null, false);
    }

    public function test_insert_is_logged_exactly_once(): void
    {
        $before = SystemSqlLog::count();

        Cidade::factory()->create();

        $after = SystemSqlLog::count();

        $this->assertEquals(1, $after - $before, 'INSERT deve gerar exatamente 1 registro de log SQL.');
    }

    public function test_logged_sql_contains_interpolated_values(): void
    {
        $cidade = Cidade::factory()->create(['nome' => 'Cidade Teste']);

        $log = SystemSqlLog::latest('id')->first();

        $this->assertNotNull($log);
        $this->assertStringNotContainsString('?', $log->sql_command, 'sql_command não deve conter placeholders.');
        $this->assertStringContainsString('Cidade Teste', $log->sql_command);
    }
}
