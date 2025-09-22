<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Container;
use PHPUnit\Framework\TestCase;

class ContainerTest extends TestCase
{
    private Container $container;

    public function setUp(): void
    {
        parent::setUp();

        $this->container = new Container();
    }

    public function test_it_get_container(): void
    {
        $expected = [
            'Lets go'
        ];

        $entries = [];
        $id = 'Lets go';

        if ($this->container->has($id)) {
            $entry = $entries[$id];

            if (is_callable($entry)) {
                $this->assertEquals($expected,  $entry($this));
            }

            $id = $entry;
        }

        $this->assertEquals($expected, $this->container->resolve($id));

    }
}