<?php

namespace Database\Seeders;

use App\Models\Asuransi;
use App\Models\Obat;
use App\Models\Tindakan;
use Illuminate\Database\Seeder;

class MasterKlinikSeeder extends Seeder
{
    public function run(): void
    {
        $tindakanList = [
            ['kode_tindakan' => 'TDK-01', 'nama_tindakan' => 'Cek Tekanan Darah & Fisik Lengkap', 'tarif' => 35000],
            ['kode_tindakan' => 'TDK-02', 'nama_tindakan' => 'Pemeriksaan Darah Lengkap', 'tarif' => 120000],
            ['kode_tindakan' => 'TDK-03', 'nama_tindakan' => 'Nebulizer / Terapi Uap', 'tarif' => 85000],
            ['kode_tindakan' => 'TDK-04', 'nama_tindakan' => 'Perawatan & Jahit Luka Ringan', 'tarif' => 150000],
            ['kode_tindakan' => 'TDK-05', 'nama_tindakan' => 'Elektrokardiogram (EKG)', 'tarif' => 180000],

            // Pemeriksaan Cepat
            ['kode_tindakan' => 'TDK-06', 'nama_tindakan' => 'Cekk Gula Darah', 'tarif' => 30000],
            ['kode_tindakan' => 'TDK-07', 'nama_tindakan' => 'Cek Kolesterol', 'tarif' => 45000],
            ['kode_tindakan' => 'TDK-08', 'nama_tindakan' => 'Cek Asam Urat', 'tarif' => 35000],
            ['kode_tindakan' => 'TDK-09', 'nama_tindakan' => 'Paket Cek Metabolik (Gula, Kolesterol, Asam Urat)', 'tarif' => 95000],
            ['kode_tindakan' => 'TDK-10', 'nama_tindakan' => 'Pemeriksaan Urine Lengkap', 'tarif' => 75000],

            // Tindakn Keperawatan dan Medis Ringan
            ['kode_tindakan' => 'TDK-11', 'nama_tindakan' => 'Suntik Obat', 'tarif' => 40000],
            ['kode_tindakan' => 'TDK-12', 'nama_tindakan' => 'Pemasangan Infus / Terapi Cairan', 'tarif' => 110000],
            ['kode_tindakan' => 'TDK-13', 'nama_tindakan' => 'Ganti Perban / Rawat Luka Tanpa Jahit', 'tarif' => 55000],
            ['kode_tindakan' => 'TDK-14', 'nama_tindakan' => 'Angkat Jahitan Luka', 'tarif' => 60000],
            ['kode_tindakan' => 'TDK-15', 'nama_tindakan' => 'Pembersihan / Irigasi Telinga (Serumen)', 'tarif' => 75000],
            ['kode_tindakan' => 'TDK-16', 'nama_tindakan' => 'Pemeriksaan dan Surat Keterangan Sehat', 'tarif' => 35000], 
            ['kode_tindakan' => 'TDK-17', 'nama_tindakan' => 'Suntik KB (1 Bulan / 3 Bulan)', 'tarif' => 35000],
            ['kode_tindakan' => 'TDK-18', 'nama_tindakan' => 'Infus Vitamin / Immune Booster', 'tarif' => 150000],
        ];

        foreach ($tindakanList as $tindakan) {
            Tindakan::create($tindakan);
        }

        $obatList = [
            // Obat Oral Umum
            ['kode_obat' => 'OBT-01', 'nama_obat' => 'Paracetamol 500mg', 'stok' => 50, 'harga' => 12000],
            ['kode_obat' => 'OBT-02', 'nama_obat' => 'Amoxicillin 500mg', 'stok' => 30, 'harga' => 25000],
            ['kode_obat' => 'OBT-03', 'nama_obat' => 'Salbutamol Inhaler', 'stok' => 0, 'harga' => 95000],
            ['kode_obat' => 'OBT-04', 'nama_obat' => 'Omeprazole 20mg', 'stok' => 25, 'harga' => 30000],
            ['kode_obat' => 'OBT-05', 'nama_obat' => 'Vitamin C 500mg', 'stok' => 4, 'harga' => 18000],
            ['kode_obat' => 'OBT-06', 'nama_obat' => 'Cetirizine 10mg', 'stok' => 40, 'harga' => 15000],
            ['kode_obat' => 'OBT-07', 'nama_obat' => 'Ibuprofen 400mg', 'stok' => 35, 'harga' => 15000],
            ['kode_obat' => 'OBT-08', 'nama_obat' => 'Antasida Doen Suspensi 60ml', 'stok' => 15, 'harga' => 14000],
            ['kode_obat' => 'OBT-09', 'nama_obat' => 'Oralit Sachet', 'stok' => 60, 'harga' => 3000],

            // Cairan Infus, Nebulizer dan Injeksi (Pasangan Tindakan)
            ['kode_obat' => 'OBT-10', 'nama_obat' => 'Cairan Infus Ringer Laktat 500ml', 'stok' => 20, 'harga' => 22000],
            ['kode_obat' => 'OBT-11', 'nama_obat' => 'Cairan Infus NaCl 0.9% 500ml', 'stok' => 25, 'harga' => 20000],
            ['kode_obat' => 'OBT-12', 'nama_obat' => 'Ventolin Nebules 2.5mg', 'stok' => 18, 'harga' => 25000],
            ['kode_obat' => 'OBT-13', 'nama_obat' => 'Ranitidine Injeksi 50mg/2ml', 'stok' => 12, 'harga' => 15000]
        ];

        foreach ($obatList as $obat) {
            Obat::create($obat);
        }

        $asuransiList = [
            ['kode' => 'BPJS', 'nama_perusahaan' => 'BPJS Kesehatan'],
            ['kode' => 'PRU', 'nama_perusahaan' => 'Prudential Indonesia'],
            ['kode' => 'ALZ', 'nama_perusahaan' => 'Allianz Life Indonesia'],
            ['kode' => 'SIN', 'nama_perusahaan' => 'Asuransi Sinar Mas'],
            ['kode' => 'MNL', 'nama_perusahaan' => 'Manulife Indonesia'],
            ['kode' => 'AXA', 'nama_perusahaan' => 'AXA Mandiri Financial Services'],
        ];

        foreach ($asuransiList as $asuransi) {
            Asuransi::create($asuransi);
        }
    }
}