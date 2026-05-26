<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class EnsureAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:ensure-admin';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Safely ensure that a super admin user exists in the database non-interactively';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = env('ADMIN_NAME', 'Super Admin');
        $email = env('ADMIN_EMAIL', 'admin@moonpik.com');
        $password = env('ADMIN_PASSWORD', '12345678');

        $this->info("Checking for admin user with email: {$email}...");

        $user = User::where('email', $email)->first();

        if ($user) {
            $this->info("Admin user already exists. Updating details...");
            $user->name = $name;
            $user->role = User::ROLE_SUPER_ADMIN;
            
            // Password is only updated if ADMIN_PASSWORD is set in env
            if (env('ADMIN_PASSWORD')) {
                $user->password = Hash::make($password);
            }
            
            $user->save();
            $this->info("✓ Admin user updated successfully.");
        } else {
            $this->info("Admin user not found. Creating a new one...");
            User::create([
                'name' => $name,
                'email' => $email,
                'role' => User::ROLE_SUPER_ADMIN,
                'password' => Hash::make($password),
            ]);
            $this->info("✓ Admin user created successfully.");
        }

        return Command::SUCCESS;
    }
}
