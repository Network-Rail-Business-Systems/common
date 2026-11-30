<?php

namespace NetworkRailBusinessSystems\Common\Tests\Unit\Enums\Logo;

use NetworkRailBusinessSystems\Common\Enums\Logo;
use NetworkRailBusinessSystems\Common\Tests\TestCase;

class LinkTest extends TestCase
{
    public function test(): void
    {
        $this->assertEquals(
            route('logos.header'),
            Logo::Header->link(),
        );
    }
}
