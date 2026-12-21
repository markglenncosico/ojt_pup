<?php
namespace App\Console\Commands;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

/** Developer tool: create the Superadmin (or reset its password) without touching any other data. */
class CreateSuperadmin extends Command {
    protected $signature = 'ojt:create-superadmin';
    protected $description = 'Create the developer Superadmin account (or reset its password)';

    public function handle(): int {
        $in = ['name' => $this->ask('Full name', 'Developer'), 'email' => $this->ask('Email'), 'password' => $this->secret('Password (min 8 characters)')];
        $v = Validator::make($in, ['name' => 'required|max:100', 'email' => 'required|email', 'password' => 'required|min:8']);
        if ($v->fails()) { foreach ($v->errors()->all() as $e) $this->error($e); return self::FAILURE; }

        $existing = User::where('email', $in['email'])->first();
        if ($existing && $existing->role !== 'superadmin') { $this->error("That email already belongs to a {$existing->role} account."); return self::FAILURE; }

        User::updateOrCreate(['email' => $in['email']], ['name' => $in['name'], 'password' => $in['password'], 'role' => 'superadmin']);
        $this->info("Superadmin ready: {$in['email']}");
        return self::SUCCESS;
    }
}
