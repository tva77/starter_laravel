<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\SystemRequestLogResource\Pages\ListSystemRequestLogs;
use App\Filament\Resources\SystemRequestLogResource\Pages\ViewSystemRequestLog;
use App\Models\SystemRequestLog;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SystemRequestLogResourceTest extends TestCase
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

    public function test_admin_can_list_request_logs(): void
    {
        $logs = SystemRequestLog::factory()->count(3)->create();

        Livewire::actingAs($this->admin)
            ->test(ListSystemRequestLogs::class)
            ->assertCanSeeTableRecords($logs);
    }

    public function test_list_shows_correct_columns(): void
    {
        SystemRequestLog::factory()->create([
            'request_method' => 'GET',
            'endpoint' => 'api/ufs',
            'login' => 'test@example.com',
        ]);

        Livewire::actingAs($this->admin)
            ->test(ListSystemRequestLogs::class)
            ->assertSee('api/ufs')
            ->assertSee('test@example.com');
    }

    public function test_can_filter_by_method(): void
    {
        SystemRequestLog::factory()->create(['request_method' => 'GET']);
        $post = SystemRequestLog::factory()->create(['request_method' => 'POST']);

        Livewire::actingAs($this->admin)
            ->test(ListSystemRequestLogs::class)
            ->filterTable('request_method', 'POST')
            ->assertCanSeeTableRecords(collect([$post]))
            ->assertCountTableRecords(1);
    }

    public function test_can_search_by_endpoint(): void
    {
        SystemRequestLog::factory()->create(['endpoint' => 'api/ufs']);
        SystemRequestLog::factory()->create(['endpoint' => 'api/cidades']);

        Livewire::actingAs($this->admin)
            ->test(ListSystemRequestLogs::class)
            ->searchTable('api/ufs')
            ->assertCountTableRecords(1);
    }

    public function test_can_view_single_request_log(): void
    {
        $log = SystemRequestLog::factory()->create([
            'request_method' => 'POST',
            'endpoint' => 'api/auth/login',
        ]);

        Livewire::actingAs($this->admin)
            ->test(ViewSystemRequestLog::class, ['record' => $log->getRouteKey()])
            ->assertSuccessful()
            ->assertSet('record.endpoint', 'api/auth/login');
    }

    public function test_user_without_permission_cannot_access(): void
    {
        $user = User::factory()->create(['active' => true]);
        $this->actingAs($user, 'web');

        $this->get('/admin/system-request-logs')->assertForbidden();
    }
}
