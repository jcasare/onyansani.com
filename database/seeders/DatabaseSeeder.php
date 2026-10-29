<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Category;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->superAdmin();
        $this->settings();
        $this->categories();
    }

    /**
     * Creates the first super admin from SUPER_ADMIN_EMAIL. A random password is
     * printed once; it must be changed, and two-factor set up, at first sign-in.
     */
    protected function superAdmin(): void
    {
        $email = env('SUPER_ADMIN_EMAIL');

        if (blank($email)) {
            $this->command->warn('SUPER_ADMIN_EMAIL is not set in .env, so no super admin account was created.');

            return;
        }

        if (User::where('email', $email)->exists()) {
            return;
        }

        $password = Str::password(20);

        User::create([
            'name' => env('SUPER_ADMIN_NAME', 'Super Admin'),
            'email' => $email,
            'password' => $password,
            'role' => Role::SuperAdmin,
            'is_active' => true,
        ]);

        $this->command->newLine();
        $this->command->info("Super admin created: {$email}");
        $this->command->info("Temporary password: {$password}");
        $this->command->warn('Copy it now. It will not be shown again.');
        $this->command->newLine();
    }

    protected function settings(): void
    {
        $home = config('onyansani.home');
        // Slides one and two use photos in public/images/brand directly.
        $home['hero']['slides'][2]['image'] = $this->copy('onyansani-hero-2.jpg', 'home');
        $home['hero']['slides'][3]['image'] = $this->copy('onyansani-hero-1.jpg', 'home');
        $home['edit']['image'] = $this->copy('onyansani-hero-sect-2-img.jpg', 'home');
        $home['statement']['image'] = $this->copy('img-left.jpg', 'home');
        $home['cta']['image'] = $this->copy('onyansani-hero-1.jpg', 'home');

        if (! Setting::where('key', 'home')->exists()) {
            Setting::put('home', $home);
        }

        if (! Setting::where('key', 'site')->exists()) {
            Setting::put('site', config('onyansani.site'));
        }
    }

    protected function categories(): void
    {
        $categories = [
            ['Bespoke Design', 'Made For You', 'onyansani-sect-2-img.jpg', true, 'One-of-one pieces cut to your measurements, from first sketch to final fitting.'],
            ['Corporate Wear', 'Made To Represent', 'corporate.jpg', true, 'Suits, uniforms and branded wear that carry your organisation with confidence.'],
            ['Traditional Wear', 'Heritage & Style', 'onyansani.jpg', true, 'Smocks, kaftans and occasion wear rooted in Ghanaian craft.'],
            ['Casual Wear', 'Everyday Ease', 'onyansani-hero-1.jpg', false, 'Relaxed, well-made pieces for the everyday.'],
        ];

        foreach ($categories as $i => [$name, $tagline, $image, $featured, $description]) {
            Category::firstOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'tagline' => $tagline,
                'description' => $description,
                'image' => $this->copy($image, 'categories'),
                'is_featured' => $featured,
                'is_published' => true,
                'sort_order' => $i,
            ]);
        }
    }

    /**
     * Copy a bundled brand photo onto the public disk so the dashboard can manage it.
     */
    protected function copy(string $file, string $directory): string
    {
        $path = "{$directory}/{$file}";

        if (! Storage::disk('public')->exists($path)) {
            Storage::disk('public')->put($path, file_get_contents(public_path("images/brand/{$file}")));
        }

        return $path;
    }
}
