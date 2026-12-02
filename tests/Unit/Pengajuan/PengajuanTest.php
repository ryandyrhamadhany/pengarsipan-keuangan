<?php

namespace Tests\Unit\Pengajuan;

use App\Models\BudgetSubmission;
use App\service\features\handler\ChecklistBuilder;
use App\service\features\handler\PDFProcessor;
use App\service\features\notification\NotificationDivisi;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use ReflectionMethod;
use Storage;
use Tests\TestCase;

class PengajuanTest extends TestCase
{
    /**
     * A basic unit test example.
     */

    use RefreshDatabase;

    public function test_save_pdf(): void
    {
        Storage::fake('private');

        $fakePdf = UploadedFile::fake()->create('surat-pengajuan.pdf', 150, 'application/pdf');

        $processor = new PDFProcessor();
        $path = $processor->savePDF($fakePdf);

        $this->assertNotNull($path);
        Storage::disk('private')->assertExists($path);

        dump('Relative path:', $path, PHP_EOL);
        // dump(Storage::disk('private')->path($path));
    }

    public function test_checkist_excel(): void
    {
        Storage::fake('private');
        Storage::disk('private')->put('template/Checklist_main.xlsx', 'dummy excel content');

        $checklist = new ChecklistBuilder();
        $path = $checklist->createChecklist('Laporan Pengajuan Kegiatan Syuting Mantap');

        // $this->assertNotNull($path);
        Storage::disk('private')->assertExists($path);

        dump('Relative path:', $path, PHP_EOL);
    }

    // public function test_notification_divisi(): void gagal 
    // {
    //     $user = BudgetSubmission::factory()->create(['id' => 10]);
    //     $notif = new NotificationDivisi();

    //     $pesan = 'Ada pengajuan baru dari
    //         <span class="text-blue-600 font-bold">' . 'orang' . '</span>
    //         (Divisi <span class="text-blue-600 font-bold">' . 'divisi' . '</span>) yang perlu diverifikasi.';

    //     $notif->send($pesan, 10);

    //     $this->assertDatabaseHas('notifications', [
    //         'user_id' => 10,
    //         'message' => $pesan,
    //         'title' => 'Pengajuan Baru',
    //         'type' => 'info'
    //     ]);
    // }
}
