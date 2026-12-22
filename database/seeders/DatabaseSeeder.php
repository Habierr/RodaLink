<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Car;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = new User([
            'name' => 'Admin RodaLink',
            'email' => 'admin@rodalink.test',
            'phone' => '0123456789',
            'password' => Hash::make('password'),
        ]);
        $admin->role = 'admin'; // role is not mass-assignable on purpose
        $admin->save();

        // Sample documents (simple SVG pictures) so the seeded customer can book straight away
        Storage::disk('local')->put('documents/ic/sample-ic.svg', $this->sampleCard('SAMPLE IC', '010203-14-5678'));
        Storage::disk('local')->put('documents/license/sample-license.svg', $this->sampleCard('SAMPLE LICENCE', 'Class D'));

        $customer = User::create([
            'name' => 'Aina Sofea binti Ahmad',
            'email' => 'aina@rodalink.test',
            'phone' => '019-8765432',
            'password' => Hash::make('password'),
            'ic_number' => '010203-14-5678',
            'address' => 'No. 12, Jalan SS 2/24, 47300 Petaling Jaya, Selangor',
            'emergency_contact_name' => 'Ahmad bin Ismail (father)',
            'emergency_contact_phone' => '012-3344556',
            'ic_image' => 'documents/ic/sample-ic.svg',
            'license_image' => 'documents/license/sample-license.svg',
        ]);

        $cars = [
            ['Perodua', 'Axia', 'BMK 2210', 'Economy', 5, 'Manual', 90],
            ['Perodua', 'Myvi', 'VBN 4521', 'Economy', 5, 'Automatic', 120],
            ['Honda', 'City', 'WXY 1234', 'Sedan', 5, 'Automatic', 150],
            ['Toyota', 'Vios', 'JHB 7765', 'Sedan', 5, 'Automatic', 130],
            ['Proton', 'X70', 'WTA 5090', 'SUV', 5, 'Automatic', 220],
            ['Toyota', 'Innova', 'PNG 3301', 'MPV', 8, 'Automatic', 250],
            ['BMW', '3 Series', 'WLX 8888', 'Luxury', 5, 'Automatic', 480],
        ];

        foreach ($cars as [$brand, $model, $plate, $type, $seats, $trans, $rate]) {
            Car::create([
                'brand' => $brand,
                'model' => $model,
                'plate_number' => $plate,
                'type' => $type,
                'seats' => $seats,
                'transmission' => $trans,
                'daily_rate' => $rate,
            ]);
        }

        // One sample booking with an online transfer payment
        $myvi = Car::where('plate_number', 'VBN 4521')->first();
        $start = now()->addDays(5)->toDateString();
        $end = now()->addDays(7)->toDateString();
        $days = Booking::countDays($start, $end);

        $booking = $customer->bookings()->create([
            'car_id' => $myvi->id,
            'start_date' => $start,
            'end_date' => $end,
            'total_days' => $days,
            'total_price' => $days * $myvi->daily_rate,
        ]);

        $booking->payment()->create([
            'method' => 'online_transfer',
            'amount' => $booking->total_price,
        ]);
    }

    private function sampleCard(string $title, string $line): string
    {
        return '<svg xmlns="http://www.w3.org/2000/svg" width="480" height="300" viewBox="0 0 480 300">'
            . '<rect width="480" height="300" rx="18" fill="#ECEFDB" stroke="#5A6B2B" stroke-width="4"/>'
            . '<text x="240" y="140" font-family="Arial" font-size="34" font-weight="bold" fill="#3E4A1A" text-anchor="middle">' . $title . '</text>'
            . '<text x="240" y="190" font-family="Arial" font-size="24" fill="#3E4A1A" text-anchor="middle">' . $line . '</text>'
            . '</svg>';
    }
}