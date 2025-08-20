<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Arisan;
use App\Models\Anggota;
use App\Notifications\IuranJatuhTempoNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SendIuranNotifications extends Command
{
    protected $signature = 'notify:iuran-jatuh-tempo';
    protected $description = 'Kirim notifikasi jatuh tempo iuran arisan';

    public function handle()
    {
        $today = Carbon::today();
        $threeDaysLater = $today->copy()->addDays(3);
        
        // Gunakan kolom 'tanggal' yang baru ditambahkan
        $arisans = Arisan::whereDate('tanggal', $threeDaysLater->format('Y-m-d'))
            ->where('status', 'aktif')
            ->get();

        foreach ($arisans as $arisan) {
            // Dapatkan anggota yang belum membayar untuk arisan ini
            $anggotaBelumBayar = Anggota::whereDoesntHave('pembayaran', function ($query) use ($arisan) {
                $query->where('arisan_id', $arisan->id_arisan);
            })->get();

            foreach ($anggotaBelumBayar as $anggota) {
                $anggota->notify(new IuranJatuhTempoNotification(
                    $arisan, 
                    $threeDaysLater
                ));
                
                $this->info("Notifikasi dikirim ke: {$anggota->nama_lengkap} untuk arisan {$arisan->nama_agenda}");
            }
        }

        $this->info('Notifikasi jatuh tempo iuran telah dikirim ke '.count($anggotaBelumBayar).' anggota.');
    }
}