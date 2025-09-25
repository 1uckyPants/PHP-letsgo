<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Attributes\Route;
use App\Models\Tickets;
use Generator;

class GeneratorExampleController
{
    public function __construct(private Tickets $ticketModel)
    {
    }

    #[Route('/examples/generator')]
    public function index()
    {
        foreach ($this->ticketModel->all() as $ticket) {
            echo $ticket['date_'] . ':' . $ticket['description_'] . '<br />';
        }
    }
}