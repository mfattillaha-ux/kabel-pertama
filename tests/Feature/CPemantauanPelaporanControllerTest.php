<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CPemantauanPelaporanControllerTest extends TestCase
{
    public function test_kasir_cannot_download_owner_payment_excel_report(): void
    {
        $kasir = new User([
            'name' => 'Kasir',
            'email' => 'kasir@example.test',
            'level' => 'kasir',
        ]);

        $this->actingAs($kasir)
            ->get(route('pemilik.laporan.pembayaran', ['export' => 'excel']))
            ->assertForbidden();
    }

    public function test_owner_downloads_operational_report_as_excel_compatible_csv(): void
    {
        $owner = new User([
            'name' => 'Pemilik',
            'email' => 'pemilik@example.test',
            'level' => 'pemilik_toko',
        ]);

        $queryBuilder = \Mockery::mock(Builder::class);
        $queryBuilder->shouldReceive('leftJoin')->twice()->andReturnSelf();
        $queryBuilder->shouldReceive('whereDate')
            ->with('sr.submitted_at', '>=', '2026-12-01')
            ->once()
            ->andReturnSelf();
        $queryBuilder->shouldReceive('whereDate')
            ->with('sr.submitted_at', '<=', '2026-12-31')
            ->once()
            ->andReturnSelf();
        $queryBuilder->shouldReceive('select')->once()->andReturnSelf();
        $queryBuilder->shouldReceive('selectSub')->once()->andReturnSelf();
        $queryBuilder->shouldReceive('orderByDesc')->once()->andReturnSelf();
        $queryBuilder->shouldReceive('get')
            ->once()
            ->andReturn(collect([
                (object) [
                    'id' => 1,
                    'request_code' => 'SR-TEST-001',
                    'nama_pelanggan' => 'Pelanggan Test',
                    'device_category' => 'laptop',
                    'device_brand' => 'Lenovo',
                    'device_model' => 'ThinkPad',
                    'service_name' => 'Perbaikan',
                    'nama_teknisi' => 'Teknisi Test',
                    'submitted_at' => '2026-12-20 10:30:00',
                    'request_status' => 'dalam_pengerjaan',
                ],
            ]));

        DB::shouldReceive('table')
            ->once()
            ->with('service_requests as sr')
            ->andReturn($queryBuilder);

        $response = $this->actingAs($owner)
            ->get(route('pemilik.laporan.operasional', [
                'tanggal_awal' => '2026-12-01',
                'tanggal_akhir' => '2026-12-31',
                'export' => 'excel',
            ]));

        $response->assertOk()
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $csv = $response->streamedContent();
        $csvLines = array_values(array_filter(
            explode("\n", substr($csv, 3)),
            fn (string $line): bool => $line !== ''
        ));

        $this->assertSame(
            [
                '1',
                'SR-TEST-001',
                'Pelanggan Test',
                'Laptop',
                'Lenovo ThinkPad',
                'Perbaikan',
                'Teknisi Test',
                '20/12/2026 10:30',
                'Dalam Pengerjaan',
            ],
            str_getcsv($csvLines[1], ';', '"', '')
        );
    }

    public function test_owner_downloads_filtered_payment_report_as_excel_compatible_csv(): void
    {
        $owner = new User([
            'name' => 'Pemilik',
            'email' => 'pemilik@example.test',
            'level' => 'pemilik_toko',
        ]);

        $queryBuilder = \Mockery::mock(Builder::class);
        $queryBuilder->shouldReceive('join')->times(6)->andReturnSelf();
        $queryBuilder->shouldReceive('whereDate')
            ->with('p.payment_date', '>=', '2026-12-01')
            ->twice()
            ->andReturnSelf();
        $queryBuilder->shouldReceive('whereDate')
            ->with('p.payment_date', '<=', '2026-12-31')
            ->twice()
            ->andReturnSelf();
        $queryBuilder->shouldReceive('select')->twice()->andReturnSelf();
        $queryBuilder->shouldReceive('orderByDesc')->twice()->andReturnSelf();
        $queryBuilder->shouldReceive('get')
            ->twice()
            ->andReturn(collect([
                (object) [
                    'payment_code' => 'PAY-TEST-001',
                    'invoice_code' => 'INV-TEST-001',
                    'request_code' => 'SR-TEST-001',
                    'nama_pelanggan' => '=2+3',
                    'payment_date' => '2026-12-20 10:30:00',
                    'payment_method' => 'transfer',
                    'amount' => 125000,
                    'payment_status' => 'terverifikasi',
                ],
            ]));
        $queryBuilder->shouldReceive('where')
            ->with('p.payment_status', 'terverifikasi')
            ->once()
            ->andReturnSelf();
        $queryBuilder->shouldReceive('sum')
            ->with('p.amount')
            ->once()
            ->andReturn(125000);
        $queryBuilder->shouldReceive('where')
            ->with('p.payment_status', 'menunggu_verifikasi')
            ->once()
            ->andReturnSelf();
        $queryBuilder->shouldReceive('count')
            ->once()
            ->andReturn(0);

        DB::shouldReceive('table')
            ->twice()
            ->with('payments as p')
            ->andReturn($queryBuilder);

        $query = [
            'tanggal_awal' => '2026-12-01',
            'tanggal_akhir' => '2026-12-31',
        ];

        $this->actingAs($owner)
            ->get(route('pemilik.laporan.pembayaran', $query))
            ->assertOk()
            ->assertSee('Unduh Excel (CSV)')
            ->assertSee('Cetak');

        $response = $this->actingAs($owner)
            ->get(route('pemilik.laporan.pembayaran', $query + ['export' => 'excel']));

        $response->assertOk()
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $csv = $response->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBFNo.;", $csv);
        $this->assertStringContainsString(
            ";PAY-TEST-001;INV-TEST-001;SR-TEST-001;'=2+3;20/12/2026;transfer;125000;terverifikasi",
            $csv
        );
    }
}
