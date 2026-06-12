<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\SystemSqlLogResource\Pages\ListSystemSqlLogs;
use App\Filament\Resources\SystemSqlLogResource\Pages\ViewSystemSqlLog;
use App\Models\SystemSqlLog;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SystemSqlLogResourceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->admin = User::factory()->create(['active' => true]);
        $this->admin->assignRole(Role::where('name', 'Administrador')->first());

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_admin_can_list_sql_logs(): void
    {
        $logs = SystemSqlLog::factory()->count(3)->create();

        Livewire::actingAs($this->admin)
            ->test(ListSystemSqlLogs::class)
            ->assertCanSeeTableRecords($logs);
    }

    public function test_list_shows_correct_columns(): void
    {
        SystemSqlLog::factory()->create([
            'statement_type' => 'INSERT',
            'sql_command' => 'insert into "ufs" ("name") values (?)',
            'login' => 'test@example.com',
        ]);

        Livewire::actingAs($this->admin)
            ->test(ListSystemSqlLogs::class)
            ->assertSee('insert into "ufs" ("name") values (?)')
            ->assertSee('test@example.com');
    }

    public function test_can_filter_by_statement_type(): void
    {
        SystemSqlLog::factory()->create(['statement_type' => 'SELECT']);
        $insert = SystemSqlLog::factory()->create(['statement_type' => 'INSERT']);

        Livewire::actingAs($this->admin)
            ->test(ListSystemSqlLogs::class)
            ->filterTable('statement_type', 'INSERT')
            ->assertCanSeeTableRecords(collect([$insert]))
            ->assertCountTableRecords(1);
    }

    public function test_can_filter_slow_queries(): void
    {
        SystemSqlLog::factory()->create(['execution_time' => 10]);
        $slow = SystemSqlLog::factory()->create(['execution_time' => 200]);

        Livewire::actingAs($this->admin)
            ->test(ListSystemSqlLogs::class)
            ->filterTable('slow', true)
            ->assertCanSeeTableRecords(collect([$slow]))
            ->assertCountTableRecords(1);
    }

    public function test_can_search_by_sql_command(): void
    {
        SystemSqlLog::factory()->create(['sql_command' => 'select * from "ufs"']);
        SystemSqlLog::factory()->create(['sql_command' => 'select * from "cidades"']);

        Livewire::actingAs($this->admin)
            ->test(ListSystemSqlLogs::class)
            ->searchTable('cidades')
            ->assertCountTableRecords(1);
    }

    public function test_can_view_single_sql_log(): void
    {
        $log = SystemSqlLog::factory()->create([
            'statement_type' => 'DELETE',
            'sql_command' => 'delete from "cidades" where "id" = ?',
        ]);

        Livewire::actingAs($this->admin)
            ->test(ViewSystemSqlLog::class, ['record' => $log->getRouteKey()])
            ->assertSuccessful()
            ->assertSet('record.statement_type', 'DELETE')
            ->assertSet('record.sql_command', 'delete from "cidades" where "id" = ?');
    }

    public function test_user_without_permission_cannot_access(): void
    {
        $user = User::factory()->create(['active' => true]);
        $this->actingAs($user, 'web');

        $this->get('/admin/system-sql-logs')->assertForbidden();
    }
}
