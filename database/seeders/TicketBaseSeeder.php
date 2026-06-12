<?php

namespace Database\Seeders;

use App\Models\Inbox;
use App\Models\TicketStatus;
use App\Models\TicketType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TicketBaseSeeder extends Seeder
{
    public function run(): void
    {
        $inboxes = [
            [
                'name' => 'Comercial',
                'description' => 'Pedidos comerciais, propostas e contactos de clientes.',
            ],
            [
                'name' => 'Apoio Técnico',
                'description' => 'Suporte técnico, incidentes e pedidos de ajuda.',
            ],
            [
                'name' => 'Recursos Humanos',
                'description' => 'Questões internas, candidaturas e gestão de pessoas.',
            ],
        ];

        foreach ($inboxes as $inbox) {
            Inbox::firstOrCreate(
                ['slug' => Str::slug($inbox['name'])],
                [
                    'name' => $inbox['name'],
                    'description' => $inbox['description'],
                    'active' => true,
                ]
            );
        }

        $statuses = [
            ['name' => 'Aberto', 'color' => '#2563eb'],
            ['name' => 'Em Tratamento', 'color' => '#f59e0b'],
            ['name' => 'Fechado', 'color' => '#16a34a'],
        ];

        foreach ($statuses as $status) {
            TicketStatus::firstOrCreate(
                ['slug' => Str::slug($status['name'])],
                [
                    'name' => $status['name'],
                    'color' => $status['color'],
                ]
            );
        }

        $types = [
            'Pedido de Informação',
            'Incidente',
            'Reclamação',
            'Pedido Comercial',
            'Pedido Interno',
        ];

        foreach ($types as $type) {
            TicketType::firstOrCreate(
                ['slug' => Str::slug($type)],
                ['name' => $type]
            );
        }
    }
}
