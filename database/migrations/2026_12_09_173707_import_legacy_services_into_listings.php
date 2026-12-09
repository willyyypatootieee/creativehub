<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function (): void {
            $services = DB::table('services')
                ->join('categories', 'categories.id', '=', 'services.category_id')
                ->select('services.*', 'categories.name as category_name', 'categories.is_active as category_active')
                ->lazyById(500, 'services.id', 'id');

            foreach ($services as $service) {
                $listingId = DB::table('listings')->insertGetId([
                    'legacy_service_id' => $service->id,
                    'freelancer_id' => $service->user_id,
                    'title' => $service->title,
                    'description' => $service->description,
                    'category' => $service->category_name,
                    'price' => $service->price,
                    'delivery_days' => 3,
                    'image_url' => $service->image ? '/storage/'.ltrim($service->image, '/') : null,
                    'status' => $service->is_active && $service->category_active ? 'published' : 'paused',
                    'created_at' => $service->created_at,
                    'updated_at' => $service->updated_at,
                ]);

                DB::table('service_orders')->where('service_id', $service->id)->whereNull('listing_id')->update([
                    'listing_id' => $listingId,
                    'freelancer_id' => $service->user_id,
                ]);
            }
        });
    }

    public function down(): void
    {
        DB::transaction(function (): void {
            $listings = DB::table('listings')->whereNotNull('legacy_service_id')->select('id', 'legacy_service_id')->lazyById();

            foreach ($listings as $listing) {
                DB::table('service_orders')->where('listing_id', $listing->id)->where('service_id', $listing->legacy_service_id)->update([
                    'listing_id' => null,
                    'freelancer_id' => null,
                ]);

                DB::table('listings')->where('id', $listing->id)->delete();
            }
        });
    }
};
