<?php

namespace NetworkRailBusinessSystems\Common\Tests\Unit\Enums\Logo;

use NetworkRailBusinessSystems\Common\Enums\Logo;
use NetworkRailBusinessSystems\Common\Tests\TestCase;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AltTest extends TestCase
{
    protected BinaryFileResponse $response;

    public function test(): void
    {
        $this->assertEquals(
            'Network Rail',
            Logo::Header->alt(),
        );
    }
}
