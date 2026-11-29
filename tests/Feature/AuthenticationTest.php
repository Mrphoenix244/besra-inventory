<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_user_can_login(): void
    {
        $user=User::query()->create(['name'=>'Admin','email'=>'admin@test.local','password'=>'Password123!','role'=>'admin','is_active'=>true]);
        $this->post('/login',['email'=>$user->email,'password'=>'Password123!'])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::query()->create(['name'=>'Nonaktif','email'=>'off@test.local','password'=>'Password123!','role'=>'petugas','is_active'=>false]);
        $this->post('/login',['email'=>'off@test.local','password'=>'Password123!'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
