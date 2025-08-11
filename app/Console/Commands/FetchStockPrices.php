<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\StockPrice;
use Carbon\Carbon;

class FetchStockPrices extends Command
{
    protected $signature = 'stocks:fetch';
    protected $description = 'Fetch stock prices from Yahoo Finance';

    public function handle()
    {
        $symbols = [
            "BBCA.JK", "BBRI.JK", "BMRI.JK", "TLKM.JK", "ASII.JK", "ADRO.JK",
            "UNVR.JK", "ICBP.JK", "AMRT.JK", "BRPT.JK", "ANTM.JK", "INDF.JK",
            "KLBF.JK", "PTBA.JK", "BBNI.JK", "BUMI.JK", "BRMS.JK", "DEWA.JK",
            "CPIN.JK", "PGAS.JK"
        ];

        foreach ($symbols as $symbol) {
            $url = "https://query1.finance.yahoo.com/v7/finance/quote?symbols={$symbol}";

            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/115.0.0.0 Safari/537.36'
            ])->get($url);

            if ($response->successful() && isset($response['quoteResponse']['result'][0])) {
                $data = $response['quoteResponse']['result'][0];
                $price = $data['regularMarketPrice'] ?? null;

                if ($price !== null) {
                    StockPrice::create([
                        'symbol'     => $symbol,
                        'price'      => $price,
                        'fetched_at' => Carbon::now(),
                    ]);

                    $this->info("Berhasil simpan harga {$symbol}: {$price}");
                } else {
                    $this->error("Tidak ada harga untuk {$symbol}");
                }
            } else {
                $this->error("Gagal mengambil harga {$symbol}");
            }
        }

    }
}
