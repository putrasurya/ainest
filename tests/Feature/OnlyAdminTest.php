<?php

use App\Enums\WebConfigEnum;
use App\Helpers\WebConfig;
use App\Models\User;
use App\Models\Role;
use App\Models\UserRole;


test("user can create AI when create AI option of only admin is off", function () {
    // assign
    $user = User::factory()->create();
    $admin = User::factory()->create();
    
    // action attach admin role
    $admin_role = Role::first();
    $role = new UserRole();
    $role->user_id = $admin->id;
    $role->role_id = $admin_role->id;
    $role->save();

    // action switch off (not only admin can create AI)
    WebConfig::UpdateConfig(WebConfigEnum::OnlyAdminCanCreateAi, false);

    // assert
    $this->actingAs($user)->get('/explore')->assertSeeText('Create AI');
    $this->actingAs($admin)->get('/explore')->assertSeeText('Create AI');
});

test("user cannot create AI when create AI option of only admin is on", function () {
    // assign
    $user = User::factory()->create();
    $admin = User::factory()->create();
    
    // action attach admin role
    $admin_role = Role::first();
    $role = new UserRole();
    $role->user_id = $admin->id;
    $role->role_id = $admin_role->id;
    $role->save();

    // action switch on (only admin can create AI)
    WebConfig::UpdateConfig(WebConfigEnum::OnlyAdminCanCreateAi, true);

    // assert
    $this->actingAs($user)->get('/explore')->assertDontSeeText('Create AI');
    $this->actingAs($admin)->get('/explore')->assertSeeText('Create AI');
});



