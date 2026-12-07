<?php

namespace Database\Seeders;

use App\Models\Complaint;
use App\Models\DriverProfile;
use App\Models\MaintenanceRecord;
use App\Models\Payment;
use App\Models\Ride;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'CityLink Administrator',
            'email' => 'admin@citylink.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '08010000000',
            'is_active' => true,
        ]);

        $passenger = User::create([
            'name' => 'Amina Passenger',
            'email' => 'passenger@citylink.test',
            'password' => Hash::make('password'),
            'role' => 'passenger',
            'phone' => '08020000000',
            'is_active' => true,
        ]);

        $driver = User::create([
            'name' => 'Tunde Driver',
            'email' => 'driver@citylink.test',
            'password' => Hash::make('password'),
            'role' => 'driver',
            'phone' => '08030000000',
            'is_active' => true,
        ]);

        DriverProfile::create([
            'user_id' => $driver->id,
            'license_number' => 'DRV-LAG-001',
            'city' => 'Lagos',
            'current_latitude' => 6.5244,
            'current_longitude' => 3.3792,
            'availability_status' => 'available',
        ]);

        $vehicle = Vehicle::create([
            'plate_number' => 'CL-102-LA',
            'make' => 'Toyota',
            'model' => 'Corolla',
            'year' => 2021,
            'city' => 'Lagos',
            'status' => 'active',
            'mileage' => 42200,
            'last_service_date' => now()->subDays(60)->toDateString(),
            'next_service_date' => now()->addDays(10)->toDateString(),
            'assigned_driver_id' => $driver->id,
        ]);

        $ride = Ride::create([
            'booking_reference' => 'CL-260510-DEMO1',
            'passenger_id' => $passenger->id,
            'driver_id' => $driver->id,
            'vehicle_id' => $vehicle->id,
            'pickup_location' => 'Ikeja City Mall',
            'destination' => 'Lekki Phase 1',
            'pickup_latitude' => 6.6145,
            'pickup_longitude' => 3.3581,
            'city' => 'Lagos',
            'status' => 'assigned',
            'fare' => 6500,
            'requested_at' => now()->subMinutes(25),
            'confirmed_at' => now()->subMinutes(24),
        ]);

        Payment::create([
            'ride_id' => $ride->id,
            'amount' => 6500,
            'method' => 'transfer',
            'status' => 'paid',
            'reference' => 'PAY-DEMO-001',
            'paid_at' => now()->subMinutes(5),
        ]);

        MaintenanceRecord::create([
            'vehicle_id' => $vehicle->id,
            'service_date' => now()->subDays(60)->toDateString(),
            'description' => 'Oil change, brake inspection, and tire rotation.',
            'cost' => 45000,
            'next_service_date' => now()->addDays(10)->toDateString(),
            'status' => 'completed',
        ]);

        Complaint::create([
            'passenger_id' => $passenger->id,
            'ride_id' => $ride->id,
            'subject' => 'Pickup delay',
            'message' => 'The assigned ride arrived later than expected.',
            'status' => 'in_review',
        ]);
    }
}
