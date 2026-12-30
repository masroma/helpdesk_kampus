<?php

namespace App\Enums;

enum UserRole: string
{
    case Pegawai = 'pegawai';
    case Mahasiswa = 'mahasiswa';
    case Petugas = 'petugas';

    public function label(): string
    {
        return match ($this) {
            self::Pegawai => 'Pegawai',
            self::Mahasiswa => 'Mahasiswa',
            self::Petugas => 'Petugas Helpdesk',
        };
    }
}
