<?php

declare(strict_types = 1);

namespace App;

use App\Exceptions\RouteNotFoundException;
use App\Service\EmailService;
use App\Service\InvoiceService;
use App\Service\PaddlePayment;
use App\Service\StripePayment;
use App\Service\PaymentGatewayServiceInterface;
use App\Service\SalesTaxService;
use Symfony\Component\Mailer\MailerInterface;

class App
{
    private static DB $db;
    public function __construct(
        protected Container $container,
        protected Router $router,
        protected array $request,
        protected Config $config
    ) {
        static::$db = new DB($config->db ?? []);

        $this->container->set(PaymentGatewayServiceInterface::class, PaddlePayment::class);
        $this->container->set(MailerInterface::class, fn() => new CustomMailer($config->mailer['dsn']));
    }

    public static function db(): DB
    {
        return static::$db;
    }

    public function run()
    {
        try {
            echo $this->router->resolve($this->request['uri'], strtolower($this->request['method']));
        } catch (RouteNotFoundException) {
            http_response_code(404);

            echo View::make('error/404');
        }
    }
}

