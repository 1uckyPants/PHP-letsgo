<?php

declare(strict_types=1);

namespace App\Models;



class Tickets extends Model
{
    public function all(): \Generator
    {
        $stmt = $this->db->query(
            'SELECT *
            FROM transactions'
        );

        foreach ($stmt as $ticket) {
            yield $ticket;
        }
    }
}