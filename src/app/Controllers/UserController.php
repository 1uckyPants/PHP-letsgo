<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Attributes\Get;
use App\Attributes\Post;
use App\View;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

class UserController
{
    #[Get('/users/create')]
    public function creat(): View
    {
        return View::make('/users/register');
    }

    #[Post('/users')]
    public function register()
    {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $firstName = explode(' ', $name)[0];

        $text = View::make('email/textEmail')->render();
        $html = View::make('email/htmlEmail')->render();

        (new \App\Models\Email())->queue(
            new Address($email),
            new Address('support@example.com', 'Support'),
            'Welcome!',
            $html,
            $text
        );

    }
}


//$text = <<<Body
//Hello $firstName
//
//Thank you for signing up!
//Body;
//
//$html = <<<HTMLBody
//<h1 style="text-align: center; color: blue;">Welcome</h1>
//Hello $firstName,
//<br /><br />
//Thank you for signing up!
//HTMLBody;