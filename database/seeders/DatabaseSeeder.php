<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Property;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'username' => 'admin',
            'name' => 'Admin User',
            'email' => 'admin@realestate.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        // Create agent users
        $agents = [
            ['username' => 'agent1', 'name' => 'John Mugisha', 'email' => 'john@realestate.com'],
            ['username' => 'agent2', 'name' => 'Alice Uwimana', 'email' => 'alice@realestate.com'],
            ['username' => 'agent3', 'name' => 'David Habimana', 'email' => 'david@realestate.com'],
            ['username' => 'agent4', 'name' => 'Grace Mukamana', 'email' => 'grace@realestate.com'],
            ['username' => 'agent5', 'name' => 'Peter Niyonzima', 'email' => 'peter@realestate.com'],
            ['username' => 'agent6', 'name' => 'Sarah Uwase', 'email' => 'sarah@realestate.com'],
            ['username' => 'agent7', 'name' => 'James Nkurunziza', 'email' => 'james@realestate.com'],
            ['username' => 'agent8', 'name' => 'Esther Mukeshimana', 'email' => 'esther@realestate.com'],
            ['username' => 'agent9', 'name' => 'Patrick Rwema', 'email' => 'patrick@realestate.com'],
        ];

        foreach ($agents as $agent) {
            User::create([
                'username' => $agent['username'],
                'name' => $agent['name'],
                'email' => $agent['email'],
                'password' => 'password',
                'role' => 'agent',
            ]);
        }

        $this->command->info('10 users created successfully.');

        // Create 50 properties
        $propertyTypes = ['House', 'Apartment', 'Villa', 'Commercial Building', 'Land'];
        $locations = [
            'Kacyiru, Kigali', 'Kimihurura, Kigali', 'Remera, Kigali',
            'Nyarutarama, Kigali', 'Gaculiro, Kigali', 'Gisozi, Kigali',
            'Kicukiro, Kigali', 'Kanombe, Kigali', 'Kibagabaga, Kigali',
            'Jabana, Gasabo', 'Rutunga, Gasabo', 'Bumbogo, Gasabo',
            'Gatsata, Gasabo', 'Nduba, Gasabo', 'Nyamirambo, Kigali',
            'Kabeza, Kigali', 'Nyabugogo, Kigali', 'Gikondo, Kigali',
            'Kagarama, Kigali', 'Nyanza, Kicukiro',
        ];
        $statuses = ['Available', 'Sold', 'Rented'];

        for ($i = 1; $i <= 50; $i++) {
            Property::create([
                'property_code' => 'PROP-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'title' => fake()->words(3, true) . ' ' . fake()->randomElement(['Property', 'Home', 'Estate', 'Residence', 'Unit']),
                'type' => $propertyTypes[array_rand($propertyTypes)],
                'price' => fake()->numberBetween(20000000, 500000000),
                'location' => $locations[array_rand($locations)],
                'description' => "Beautiful " . fake()->randomElement(['modern', 'spacious', 'luxury', 'cozy', 'elegant']) . " property located in " . $locations[array_rand($locations)] . ". This property offers " . fake()->randomElement(['excellent views', 'great amenities', 'peaceful environment', 'easy access to public transport', 'secure neighborhood']) . ". Ideal for " . fake()->randomElement(['families', 'investors', 'professionals', 'retirees', 'businesses']) . ".",
                'bedrooms' => fake()->numberBetween(1, 6),
                'bathrooms' => fake()->numberBetween(1, 4),
                'size' => fake()->numberBetween(50, 500),
                'status' => $statuses[array_rand($statuses)],
                'image' => null,
                'created_at' => Carbon::now()->subDays(rand(1, 365)),
            ]);
        }

        $this->command->info('50 properties created successfully.');

        // Create 100 clients
        $firstNames = [
            'Jean', 'Marie', 'Pierre', 'Paul', 'Jacques', 'Andre', 'Michel', 'Emmanuel',
            'Patrick', 'Eric', 'Olivier', 'Thomas', 'Samuel', 'Joseph', 'Daniel',
            'Ange', 'Diane', 'Chantal', 'Jeannette', 'Francoise', 'Agnes', 'Monique',
            'Beatrice', 'Claudine', 'Josephine', 'Marcel', 'Albert', 'Theogene',
            'Augustin', 'Emile', 'Leonard', 'Fidele', 'Celestin', 'Appolinaire',
        ];

        $lastNames = [
            'Habarurema', 'Mugisha', 'Uwimana', 'Habimana', 'Niyonzima',
            'Mukamana', 'Nkurunziza', 'Rwema', 'Mukeshimana', 'Uwase',
            'Hakizimana', 'Bizimana', 'Nzeyimana', 'Bazimenyimana', 'Manzi',
            'Iradukunda', 'Muhire', 'Nshuti', 'Tuyishime', 'Uwizeyimana',
        ];

        for ($i = 1; $i <= 100; $i++) {
            Client::create([
                'name' => $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)],
                'email' => 'client' . $i . '@email.com',
                'phone' => '+250 7' . rand(20, 30) . ' ' . rand(100, 999) . ' ' . rand(100, 999),
                'address' => $locations[array_rand($locations)],
                'preferred_property_type' => $propertyTypes[array_rand($propertyTypes)],
                'budget' => fake()->numberBetween(10000000, 400000000),
                'created_at' => Carbon::now()->subDays(rand(1, 365)),
            ]);
        }

        $this->command->info('100 clients created successfully.');

        // Create 200 transactions
        $clients = Client::all();
        $properties = Property::all();
        $clientIds = $clients->pluck('client_id')->toArray();
        $propertyIds = $properties->pluck('property_id')->toArray();

        // For sold/rented properties, ensure they get one transaction each
        $soldRentedProperties = $properties->whereIn('status', ['Sold', 'Rented']);
        $usedPropertyIds = [];

        foreach ($soldRentedProperties as $property) {
            Transaction::create([
                'client_id' => $clientIds[array_rand($clientIds)],
                'property_id' => $property->property_id,
                'transaction_type' => $property->status === 'Sold' ? 'Sale' : 'Rental',
                'amount' => $property->price,
                'transaction_date' => Carbon::now()->subDays(rand(1, 180)),
                'payment_status' => 'Paid',
                'notes' => fake()->optional()->sentence(),
                'created_at' => Carbon::now()->subDays(rand(1, 180)),
            ]);
            $usedPropertyIds[] = $property->property_id;
        }

        // Create remaining transactions for available properties (each property can have multiple transactions)
        $remainingCount = 200 - count($usedPropertyIds);
        $availablePropertyIds = $properties->where('status', 'Available')->pluck('property_id')->toArray();

        for ($i = 0; $i < $remainingCount && !empty($availablePropertyIds); $i++) {
            Transaction::create([
                'client_id' => $clientIds[array_rand($clientIds)],
                'property_id' => $availablePropertyIds[array_rand($availablePropertyIds)],
                'transaction_type' => fake()->randomElement(['Sale', 'Rental']),
                'amount' => fake()->numberBetween(1000000, 50000000),
                'transaction_date' => Carbon::now()->subDays(rand(1, 365)),
                'payment_status' => fake()->randomElement(['Paid', 'Pending']),
                'notes' => fake()->optional()->sentence(),
                'created_at' => Carbon::now()->subDays(rand(1, 365)),
            ]);
        }

        $this->command->info('200 transactions created successfully.');
        $this->command->info('');
        $this->command->info('=====================================');
        $this->command->info('Real Estate Management System Seeded!');
        $this->command->info('=====================================');
        $this->command->info('');
        $this->command->info('Admin Login:');
        $this->command->info('  Email: admin@realestate.com');
        $this->command->info('  Password: password');
        $this->command->info('');
        $this->command->info('Agent Login:');
        $this->command->info('  Email: john@realestate.com');
        $this->command->info('  Password: password');
    }
}
