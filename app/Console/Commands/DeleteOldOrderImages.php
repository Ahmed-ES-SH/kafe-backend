<?php

namespace App\Console\Commands;


use Illuminate\Console\Command;
use App\Models\Order;
use Illuminate\Support\Facades\File;

class DeleteOldOrderImages extends Command
{
    protected $signature = 'orders:delete-old-images';
    protected $description = 'Delete images of orders closed more than 20 days ago';

    public function handle()
    {
        $cutoffDate = now()->subDays(20);

        $orders = Order::with('images')
            ->where('status', 'cancelled')
            ->whereNotNull('closed_at')
            ->where('closed_at', '<=', $cutoffDate)
            ->get();

        foreach ($orders as $order) {
            // حذف الصورة الرئيسية إن وجدت
            if ($order->image) {
                $imageName = basename(parse_url($order->image, PHP_URL_PATH));
                $filePath = public_path('images/orders/' . $imageName);
                if (File::exists($filePath)) {
                    File::delete($filePath);
                }
            }

            // حذف الصور الإضافية
            foreach ($order->images as $image) {
                $imageName = basename(parse_url($image->image, PHP_URL_PATH));
                $filePath = public_path('images/orders/' . $imageName);
                if (File::exists($filePath)) {
                    File::delete($filePath);
                }

                // حذف من قاعدة البيانات
                $image->delete();
            }

            $this->info("Deleted images for order #{$order->id}");
        }

        return 0;
    }
}
