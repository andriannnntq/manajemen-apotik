<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ObatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $obat = [
            ['kode' => 'OB001', 'nama' => 'Paracetamol 500mg', 'kategori' => 'Analgesik', 'satuan' => 'Strip', 'harga_beli' => 500, 'harga_jual' => 1000, 'stok' => 100, 'min_stok' => 10],
            ['kode' => 'OB002', 'nama' => 'Ibuprofen 400mg', 'kategori' => 'Anti-inflamasi', 'satuan' => 'Tablet', 'harga_beli' => 800, 'harga_jual' => 1500, 'stok' => 80, 'min_stok' => 10],
            ['kode' => 'OB003', 'nama' => 'Amoxicillin 500mg', 'kategori' => 'Antibiotik', 'satuan' => 'Kapsul', 'harga_beli' => 2000, 'harga_jual' => 4000, 'stok' => 50, 'min_stok' => 15],
            ['kode' => 'OB004', 'nama' => 'Vitamin C 500mg', 'kategori' => 'Vitamin', 'satuan' => 'Tablet', 'harga_beli' => 1000, 'harga_jual' => 2000, 'stok' => 120, 'min_stok' => 20],
            ['kode' => 'OB005', 'nama' => 'Loratadine 10mg', 'kategori' => 'Antihistamin', 'satuan' => 'Tablet', 'harga_beli' => 1500, 'harga_jual' => 3000, 'stok' => 60, 'min_stok' => 10],
            ['kode' => 'OB006', 'nama' => 'Omeprazole 20mg', 'kategori' => 'Maag', 'satuan' => 'Kapsul', 'harga_beli' => 3000, 'harga_jual' => 6000, 'stok' => 40, 'min_stok' => 15],
            ['kode' => 'OB007', 'nama' => 'Metformin 500mg', 'kategori' => 'Diabetes', 'satuan' => 'Tablet', 'harga_beli' => 2500, 'harga_jual' => 5000, 'stok' => 75, 'min_stok' => 20],
            ['kode' => 'OB008', 'nama' => 'Amlodipine 5mg', 'kategori' => 'Tekanan Darah', 'satuan' => 'Tablet', 'harga_beli' => 2000, 'harga_jual' => 4500, 'stok' => 55, 'min_stok' => 15],
            ['kode' => 'OB009', 'nama' => 'Salbutamol Inhaler', 'kategori' => 'Pernapasan', 'satuan' => 'Botol', 'harga_beli' => 15000, 'harga_jual' => 30000, 'stok' => 20, 'min_stok' => 5],
            ['kode' => 'OB010', 'nama' => 'Antibiotik Salep', 'kategori' => 'Topikal', 'satuan' => 'Tube', 'harga_beli' => 5000, 'harga_jual' => 10000, 'stok' => 45, 'min_stok' => 10],
        ];

        foreach ($obat as $item) {
            \App\Models\Obat::create($item);
        }
    }
}
