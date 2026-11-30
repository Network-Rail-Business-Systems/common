<?php

namespace NetworkRailBusinessSystems\Common\Tests\Unit\Enums\Logo;

use NetworkRailBusinessSystems\Common\Enums\Logo;
use NetworkRailBusinessSystems\Common\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LinkTest extends TestCase
{
    protected BinaryFileResponse $response;

    #[DataProvider('expectations')]
    public function test(Logo $logo, string $expected): void
    {
        $this->assertEquals(
            route($expected),
            $logo->link(),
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
