<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use Tests\TestCase;

class UserRoleTest extends TestCase
{
    /** @test */
    public function it_has_correct_values()
    {
        $this->assertEquals('admin', UserRole::ADMIN->value);
        $this->assertEquals('organizer', UserRole::ORGANIZER->value);
        $this->assertEquals('customer', UserRole::CUSTOMER->value);
    }

    /** @test */
    public function it_can_be_created_from_string()
    {
        $this->assertEquals(UserRole::ADMIN, UserRole::from('admin'));
        $this->assertEquals(UserRole::ORGANIZER, UserRole::from('organizer'));
        $this->assertEquals(UserRole::CUSTOMER, UserRole::from('customer'));
    }

    /** @test */
    public function it_throws_exception_for_invalid_value()
    {
        $this->expectException(\ValueError::class);
        UserRole::from('invalid_role');
    }
}
