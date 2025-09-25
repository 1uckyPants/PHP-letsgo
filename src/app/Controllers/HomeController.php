<?php

declare(strict_types = 1);

namespace App\Controllers;

use App\Attributes\Get;
use App\Attributes\Post;
use App\Attributes\Route;
use App\Container;
use App\Service\InvoiceService;
use App\View;
use App\App;

class HomeController
{
    public function __construct(private InvoiceService $invoiceService)
    {

    }

    #[Get(routePath: '/home')]
    #[Get('/')]
    public function index(): View
    {
        $this->invoiceService->process([], 25);

        return View::make('index');
    }

    #[Get('/')]
    public function store()
    {

    }

    #[Post('/')]
    public function update()
    {

    }
}
