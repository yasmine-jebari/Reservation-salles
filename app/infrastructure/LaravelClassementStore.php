<?php

namespace App\Infrastructure;

use App\Application\ClassementStore;
use DateTimeImmutable;
use Illuminate\Support\Facades\DB;

class LaravelClassementStore implements ClassementStore
{
    public function compterReservationsParSalle(DateTimeImmutable $debut, DateTimeImmutable $fin): array
    {
        return DB::table('rooms')
            ->leftJoin('reservations', function ($jointure) use ($debut, $fin) {
                $jointure->on('reservations.room_id', '=', 'rooms.id')
                    ->where('reservations.status', '=', 'confirmed')
                    ->where('reservations.starts_at', '>=', $debut->format('Y-m-d H:i:s'))
                    ->where('reservations.starts_at', '<', $fin->format('Y-m-d H:i:s'));
            })
            ->where('rooms.is_active', 1)
            ->groupBy('rooms.id', 'rooms.name')
            ->selectRaw('rooms.id as id, rooms.name as name, COUNT(reservations.id) as total')
            ->orderByDesc('total')
            ->orderBy('rooms.name')
            ->get()
            ->map(fn ($ligne) => (array) $ligne)
            ->all();
    }
}