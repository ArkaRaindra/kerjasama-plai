<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateKerjasamaAdmin extends Command
{
    protected $signature = 'kerjasama:admin {email : Email admin} {--name= : Nama admin}';

    protected $description = 'Buat atau aktifkan akun administrator Biro Bisnis dan Kerja Sama';

    public function handle(): int
    {
        $email = trim($this->argument('email'));
        $validator = Validator::make(['email' => $email], ['email' => 'required|email|max:255']);
        if ($validator->fails()) {
            $this->error('Masukkan alamat email yang valid.');

            return self::FAILURE;
        }
        $name = $this->option('name') ?: $this->ask('Nama admin', 'Administrator Kerja Sama');
        $password = $this->secret('Password baru (minimal 12 karakter)');
        if (! is_string($password) || mb_strlen($password) < 12) {
            $this->error('Password minimal 12 karakter.');

            return self::FAILURE;
        }
        if ($password !== $this->secret('Ulangi password')) {
            $this->error('Konfirmasi password tidak sama.');

            return self::FAILURE;
        }
        $user = User::query()->firstOrNew(['email' => $email]);
        $user->name = $name;
        $user->password = $password;
        $user->is_admin = true;
        $user->save();
        $this->info('Akun admin siap. Buka '.url('/admin'));

        return self::SUCCESS;
    }
}
