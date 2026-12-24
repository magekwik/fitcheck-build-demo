<?php

declare(strict_types=1);

namespace Acme\Broken\Model;

use Acme\Missing\Service;

class Greeter
{
    public function __construct(private Service $service)
    {
    }

    public function greet(): string
    {
        return $this->service->hello();
    }
}
