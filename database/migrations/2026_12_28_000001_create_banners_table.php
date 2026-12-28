<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('banners')) {
            return;
        }

        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('image_path');
            $table->string('alt_text')->nullable();
            $table->string('link_url')->nullable()->default('#produk');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();
        $defaults = [
            [
                'image_path' => 'images/banners/banner-hero-segerin.jpg',
                'alt_text' => 'Habis makan pedas? Segerin, Dong! Kedondong & Yogurt',
                'link_url' => '#produk',
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'image_path' => 'images/banners/banner-lineup-varian.jpg',
                'alt_text' => 'Pilih Dong Favoritmu — Sachet Praktis, Kemasan Keluarga, Botol Siap Minum',
                'link_url' => '#produk',
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'image_path' => 'images/banners/banner-promo-pedas.jpg',
                'alt_text' => 'Asam Manis Khas Kedondong — Nikmat Disajikan Dingin, Tersedia di Toko Resmi',
                'link_url' => '#beli',
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($defaults as $row) {
            if (file_exists(public_path($row['image_path']))) {
                DB::table('banners')->insert($row);
            }
        }
    }

    public function down()
    {
        Schema::dropIfExists('banners');
    }
};
