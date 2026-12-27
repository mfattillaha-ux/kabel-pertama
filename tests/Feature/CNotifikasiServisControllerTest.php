<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CNotifikasiServisControllerTest extends TestCase
{
    public function test_admin_notification_index_renders_service_data(): void
    {
        $service = (object) [
            'id' => 1,
            'request_code' => 'SR-TEST-001',
            'nama_pelanggan' => 'Pelanggan Test',
            'device_category' => 'laptop',
            'device_brand' => 'Lenovo',
            'request_status' => 'dalam_pengerjaan',
        ];

        $query = \Mockery::mock(Builder::class);
        $query->shouldReceive('leftJoin')->once()->andReturnSelf();
        $query->shouldReceive('select')->once()->andReturnSelf();
        $query->shouldReceive('orderByDesc')->once()->andReturnSelf();
        $query->shouldReceive('paginate')
            ->once()
            ->with(10)
            ->andReturn(new LengthAwarePaginator(collect([$service]), 1, 10));

        DB::shouldReceive('table')
            ->once()
            ->with('service_requests as sr')
            ->andReturn($query);

        $admin = new User([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'level' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('notifikasi.admin.index'))
            ->assertOk()
            ->assertSee('SR-TEST-001')
            ->assertSee('Pelanggan Test');
    }
}
