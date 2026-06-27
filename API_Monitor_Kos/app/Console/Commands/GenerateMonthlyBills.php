<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\penyewaan;
use App\Models\pembayaran;
use Carbon\Carbon;

class GenerateMonthlyBills extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tagihan:generate {--date= : The date to run the generator for (YYYY-MM-DD)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate monthly bills for active tenancies exactly 1 month from their start date';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $targetDate = $this->option('date') ? Carbon::parse($this->option('date')) : Carbon::today();
        
        $activeTenancies = penyewaan::where('status_sewa', 'aktif')->with('kamar')->get();

        $generatedCount = 0;

        foreach ($activeTenancies as $tenancy) {
            $startDate = Carbon::parse($tenancy->tanggal_masuk);
            
            // Cek sudah berapa bulan berlalu sejak tanggal_masuk
            $monthsPassed = $startDate->diffInMonths($targetDate);
            
            if ($monthsPassed > 0) {
                // Tanggal tagihan yang diharapkan untuk bulan ini
                // addMonthsNoOverflow memastikan kalau tgl masuk 31 Jan, bulan depan jadi 28 Feb
                $expectedBillingDate = $startDate->copy()->addMonthsNoOverflow($monthsPassed);
                
                // Jika tanggal hari ini sama dengan tanggal tagihan yang diharapkan
                if ($expectedBillingDate->isSameDay($targetDate)) {
                    
                    // Validasi: apakah tagihan sudah dibuat untuk tanggal ini?
                    $exists = pembayaran::where('penyewaans_id', $tenancy->id)
                        ->whereDate('periode', $expectedBillingDate->format('Y-m-d'))
                        ->exists();

                    if (!$exists) {
                        pembayaran::create([
                            'penyewaans_id' => $tenancy->id,
                            'periode' => $expectedBillingDate->format('Y-m-d'),
                            'jumlah' => $tenancy->kamar->harga_sewa,
                            'status' => 'menunggu'
                        ]);
                        $generatedCount++;
                        $this->info("Berhasil membuat tagihan untuk penyewaan ID {$tenancy->id} untuk tanggal {$expectedBillingDate->format('Y-m-d')}");
                    }
                }
            }
        }

        $this->info("Proses selesai. Sebanyak {$generatedCount} tagihan berhasil dibuat untuk tanggal " . $targetDate->format('Y-m-d'));
    }
}
