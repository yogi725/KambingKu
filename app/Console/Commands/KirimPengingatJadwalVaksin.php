<?php

namespace App\Console\Commands;

use App\Services\VaccinationReminderService;
use Illuminate\Console\Command;

class KirimPengingatJadwalVaksin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vaksin:kirim-pengingat';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Kirim notifikasi email H-1 (sehari sebelum jadwal) untuk jadwal vaksinasi ternak';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $sentCount = VaccinationReminderService::sendDueReminders();

        $this->info("Pengingat jadwal vaksin H-1 terkirim: {$sentCount} email.");

        return self::SUCCESS;
    }
}
