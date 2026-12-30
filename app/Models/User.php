<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// role dan is_active sengaja tidak fillable supaya tidak bisa diisi lewat form.
#[Fillable(['name', 'email', 'password', 'nomor_induk', 'unit'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_active' => 'boolean',
        ];
    }

    public function isPetugas(): bool
    {
        return $this->role === UserRole::Petugas;
    }

    /**
     * Email disimpan huruf kecil supaya cocok dengan masukan di halaman login.
     *
     * @return Attribute<string, string>
     */
    protected function email(): Attribute
    {
        return Attribute::set(fn (string $value) => mb_strtolower(trim($value)));
    }

    /**
     * NIM dan NIP disimpan huruf besar supaya cocok dengan masukan di halaman login.
     *
     * @return Attribute<string|null, string|null>
     */
    protected function nomorInduk(): Attribute
    {
        return Attribute::set(fn (?string $value) => $value === null ? null : mb_strtoupper(trim($value)));
    }
}
