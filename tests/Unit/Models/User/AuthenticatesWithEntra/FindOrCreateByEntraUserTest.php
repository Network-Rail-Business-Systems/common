<?php

namespace NetworkRailBusinessSystems\Common\Tests\Unit\Models\User\AuthenticatesWithEntra;

use NetworkRailBusinessSystems\Common\Models\User;
use NetworkRailBusinessSystems\Common\Tests\TestCase;
use NetworkRailBusinessSystems\Entra\Models\EntraUser;
use Symfony\Component\HttpKernel\Exception\HttpException;

class FindOrCreateByEntraUserTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->useDatabase();
        $this->useDirectoryEmulator();
    }

    public function test(): void
    {
        $this->assertInstanceOf(
            User::class,
            User::findOrCreateByEntraUser(
                EntraUser::make([
                    'id' => 'abc123',
                    'userPrincipalName' => 'bob',
                ]),
            ),
        );
    }

    public function testHandles(): void
    {
        $this->directoryShouldReturnEmpty();

        $this->expectException(HttpException::class);
        $this->expectExceptionMessage('You were not found in the directory; this is usually because your Entra account is new or incomplete.');

        User::findOrCreateByEntraUser(
            EntraUser::make([
                'id' => 'zxczx',
                'userPrincipalName' => 'bob',
            ]),
        );
    }
}
