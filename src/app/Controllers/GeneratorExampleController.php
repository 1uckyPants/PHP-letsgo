<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Tickets;
use Generator;

class GeneratorExampleController
{
    public function __construct(private Tickets $ticketModel)
    {
    }

    public function index()
    {
        foreach ($this->ticketModel->all() as $ticket) {
            echo $ticket['date_'] . ':' . $ticket['description_'] . '<br />';
        }
    }
}