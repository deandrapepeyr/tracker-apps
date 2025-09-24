<?php

namespace Database\Seeders;

use App\Models\Shipment;
use App\Models\TrackingEvent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class TrackingSeeder extends Seeder
{
    public function run(): void
    {
        $shipment = Shipment::firstOrCreate(
            ['tracking_number' => 'TRK123456789'],
            [
                'courier' => 'JNE',
                'sender_name' => 'Andi Pratama',
                'receiver_name' => 'Budi Santoso',
                'origin_address' => 'Gudang Utama, Jakarta',
                'destination_address' => 'Jl. Melati No. 12, Bandung',
                'last_status' => 'Sedang dikirim (On Delivery)',
                'last_location' => 'Bandung - Kota',
                'eta' => now()->addDay(),
            ]
        );

        $events = [
            [
                'event_time' => now()->subHours(1),
                'status' => 'Sedang dikirim ke alamat penerima',
                'location' => 'Bandung - Kota',
                'note' => 'Kurir dalam perjalanan',
            ],
            [
                'event_time' => now()->subHours(8),
                'status' => 'Tiba di kantor cabang',
                'location' => 'Bandung - Hub',
                'note' => null,
            ],
            [
                'event_time' => now()->subDay(),
                'status' => 'Berangkat dari asal',
                'location' => 'Jakarta - Gudang',
                'note' => 'Paket diproses di gudang',
            ],
        ];

        foreach ($events as $data) {
            TrackingEvent::updateOrCreate(
                [
                    'shipment_id' => $shipment->id,
                    'event_time' => $data['event_time'],
                    'status' => $data['status'],
                ],
                [
                    'location' => $data['location'],
                    'note' => $data['note'],
                ]
            );
        }
    }
}























