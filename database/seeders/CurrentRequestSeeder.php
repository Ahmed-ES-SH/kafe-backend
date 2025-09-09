<?php

namespace Database\Seeders;

use App\Models\CurrentRequest;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class CurrentRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get random buyer and seller
        $buyer = User::inRandomOrder()->first();
        $seller = User::inRandomOrder()->first();

        // Make sure buyer and seller are not the same
        if ($buyer && $seller && $buyer->id === $seller->id) {
            $seller = User::where('id', '!=', $buyer->id)->inRandomOrder()->first();
        }

        // Get a random service
        $service = Service::inRandomOrder()->first();

        if ($buyer && $seller && $service) {
            $amount = $service->price;
            $commission = $amount * 0.20; // 20% commission example
            $netAmount = $amount - $commission;

            CurrentRequest::create([
                'service_id'   => $service->id,
                'buyer_id'     => $buyer->id,
                'seller_id'    => $seller->id,
                'amount'       => $amount,
                'commission'   => $commission,
                'net_amount'   => $netAmount,
                'status'       => 'pending',
            ]);
        }
    }
}
