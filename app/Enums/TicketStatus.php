<?php

namespace App\Enums;

enum TicketStatus: string
{
    case Baru = 'baru';
    case Diproses = 'diproses';
    case Menunggu = 'menunggu';
    case Selesai = 'selesai';
    case Ditutup = 'ditutup';

    public function label(): string
    {
        return match ($this) {
            self::Baru => 'Baru',
            self::Diproses => 'Diproses',
            self::Menunggu => 'Menunggu balasan pelapor',
            self::Selesai => 'Selesai',
            self::Ditutup => 'Ditutup',
        };
    }

    /**
     * Status yang masih perlu dikerjakan.
     *
     * @return list<self>
     */
    public static function aktif(): array
    {
        return [self::Baru, self::Diproses, self::Menunggu];
    }

    public function isAktif(): bool
    {
        return in_array($this, self::aktif(), true);
    }
}
