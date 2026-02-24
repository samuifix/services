<?php

namespace App\Console\Commands;

use App\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreatePartnerDemoCommand extends Command
{
    protected $signature = 'partner:create-demo
                            {--username=partner_demo : Login username}
                            {--password=Demo123! : Password}
                            {--email=partner_demo@demo.test : Email}';

    protected $description = 'Create a demo partner user for testing (username/password shown on Partner page)';

    public function handle()
    {
        $username = $this->option('username');
        $email = $this->option('email');
        $password = $this->option('password');

        if (strlen($password) < 6) {
            $this->error('Password must be at least 6 characters.');
            return Command::FAILURE;
        }

        $user = User::where('username', $username)->orWhere('email', $email)->first();

        if ($user) {
            $this->warn("User '{$username}' or email '{$email}' already exists.");
            if ($this->confirm('Update password for this user?', true)) {
                $user->update(['password' => Hash::make($password)]);
                $this->info("Password updated for {$username}.");
            }
            $this->info('Login at: ' . url('/login'));
            return Command::SUCCESS;
        }

        $user = User::create([
            'name' => 'Partner Demo',
            'username' => $username,
            'email' => $email,
            'password' => Hash::make($password),
            'user_type' => 0,
            'user_status' => 1,
            'email_verified' => 1,
            'country_id' => 0,
        ]);
        $user->ensureReferralCode();

        $this->info('Demo partner user created.');
        $this->info('Login at: ' . url('/login'));
        $this->info("Username: {$username}");
        $this->info('Password: (as set; default Demo123!)');

        return Command::SUCCESS;
    }
}
