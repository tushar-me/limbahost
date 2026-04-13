<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Package;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@limbahost.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        // $webHosting = Category::firstOrCreate(
        //     ['slug' => 'web-hosting'],
        //     [
        //         'name' => 'Web Hosting',
        //         'description' => 'Ideal for personal and small business websites',
        //         'icon' => '🌐',
        //         'is_active' => true,
        //         'sort_order' => 1,
        //     ]
        // );

        // $vpsHosting = Category::firstOrCreate(
        //     ['slug' => 'vps-hosting'],
        //     [
        //         'name' => 'VPS Hosting',
        //         'description' => 'Full control with a Virtual Private Server',
        //         'icon' => '🖥',
        //         'is_active' => true,
        //         'sort_order' => 2,
        //     ]
        // );

        // $resellerHosting = Category::firstOrCreate(
        //     ['slug' => 'reseller-hosting'],
        //     [
        //         'name' => 'Reseller Hosting',
        //         'description' => 'Start your own hosting business',
        //         'icon' => '🏪',
        //         'is_active' => true,
        //         'sort_order' => 3,
        //     ]
        // );

        // Package::firstOrCreate(
        //     ['slug' => 'web-starter-monthly'],
        //     [
        //         'category_id' => $webHosting->id,
        //         'name' => 'Starter',
        //         'description' => 'Perfect for getting started',
        //         'price' => 120,
        //         'billing_cycle' => 'monthly',
        //         'features' => ['1 Website', '5 GB SSD Storage', 'Free SSL Certificate', '5 Email Accounts', 'cPanel Access'],
        //         'is_featured' => false,
        //         'is_active' => true,
        //         'sort_order' => 1,
        //     ]
        // );

        // Package::firstOrCreate(
        //     ['slug' => 'web-business-monthly'],
        //     [
        //         'category_id' => $webHosting->id,
        //         'name' => 'Business',
        //         'description' => 'For growing businesses',
        //         'price' => 250,
        //         'billing_cycle' => 'monthly',
        //         'features' => ['5 Websites', '20 GB SSD Storage', 'Free SSL Certificate', 'Unlimited Email Accounts', 'Free Domain', 'cPanel Access', 'Daily Backup'],
        //         'is_featured' => true,
        //         'is_active' => true,
        //         'sort_order' => 2,
        //         'badge_text' => 'Most Popular',
        //     ]
        // );

        // Package::firstOrCreate(
        //     ['slug' => 'web-pro-monthly'],
        //     [
        //         'category_id' => $webHosting->id,
        //         'name' => 'Pro',
        //         'description' => 'Maximum power for professionals',
        //         'price' => 450,
        //         'billing_cycle' => 'monthly',
        //         'features' => ['Unlimited Websites', '50 GB SSD Storage', 'Free SSL Certificate', 'Unlimited Email Accounts', 'Free Domain', 'cPanel Access', 'Daily Backup', 'Priority Support', 'Cloudflare CDN'],
        //         'is_featured' => false,
        //         'is_active' => true,
        //         'sort_order' => 3,
        //     ]
        // );

        // Package::firstOrCreate(
        //     ['slug' => 'vps-basic-monthly'],
        //     [
        //         'category_id' => $vpsHosting->id,
        //         'name' => 'VPS Basic',
        //         'description' => 'Entry-level VPS with full root access',
        //         'price' => 890,
        //         'billing_cycle' => 'monthly',
        //         'features' => ['1 vCPU Core', '2 GB RAM', '20 GB SSD', '2 TB Bandwidth', 'Full Root Access', 'Linux/Windows OS'],
        //         'is_featured' => false,
        //         'is_active' => true,
        //         'sort_order' => 1,
        //     ]
        // );

        // Package::firstOrCreate(
        //     ['slug' => 'vps-standard-monthly'],
        //     [
        //         'category_id' => $vpsHosting->id,
        //         'name' => 'VPS Standard',
        //         'description' => 'Balanced performance for demanding apps',
        //         'price' => 1500,
        //         'billing_cycle' => 'monthly',
        //         'features' => ['2 vCPU Cores', '4 GB RAM', '40 GB SSD', '4 TB Bandwidth', 'Full Root Access', 'Free cPanel License', 'Daily Snapshot'],
        //         'is_featured' => true,
        //         'is_active' => true,
        //         'sort_order' => 2,
        //         'badge_text' => 'Best Value',
        //     ]
        // );

        // Package::firstOrCreate(
        //     ['slug' => 'reseller-lite-monthly'],
        //     [
        //         'category_id' => $resellerHosting->id,
        //         'name' => 'Reseller Lite',
        //         'description' => 'Start a small hosting business',
        //         'price' => 1310,
        //         'billing_cycle' => 'monthly',
        //         'features' => ['20 cPanel Accounts', '50 GB SSD Storage', 'Free WHMCS License', 'WHM Access', 'Free SSL for all accounts', 'Unlimited Bandwidth'],
        //         'is_featured' => false,
        //         'is_active' => true,
        //         'sort_order' => 1,
        //     ]
        // );
    }
}
