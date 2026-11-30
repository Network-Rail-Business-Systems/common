<?php

namespace NetworkRailBusinessSystems\Common\Tests\Unit\Enums\Logo;

use NetworkRailBusinessSystems\Common\Enums\Logo;
use NetworkRailBusinessSystems\Common\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class RouteTest extends TestCase
{
    #[DataProvider('expectations')]
    public function test(Logo $logo, string $expected): void
    {
        $this->assertEquals(
            $expected,
            $logo->route(),
        );
    }

    public static function expectations(): array
    {
        return [
            [
                'logo' => Logo::Header,
                'expected' => 'logos.header',
            ],
            [
                'logo' => Logo::Footer,
                'expected' => 'logos.footer',
            ],
            [
                'logo' => Logo::MailHeader,
                'expected' => 'logos.mail.header',
            ],
            [
                'logo' => Logo::MailFooter,
                'expected' => 'logos.mail.footer',
            ],
        ];
    }
}
