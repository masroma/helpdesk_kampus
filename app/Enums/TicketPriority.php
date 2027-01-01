<?php

namespace App\Enums;

enum TicketPriority: string
{
    case Rendah = 'rendah';
    case Sedang = 'sedang';
    case Tinggi = 'tinggi';
    case Mendesak = 'mendesak';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return array_column(
            array_map(fn (self $p) => ['value' => $p->value, 'label' => $p->label()], self::cases()),
            'label',
            'value',
        );
    }
}
