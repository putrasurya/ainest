<?php

use App\Models\User;
use App\Models\Prompt;
use App\Models\Workbook;


test("new user has no workbook", function () {
    // assign
    $user = User::factory()->create();

    // assert
    $this->actingAs($user)->get('/workbook')->assertSeeText('No Data');
});


test("user has one workbook", function () {
    // assign
    $user = User::factory()->create();
    $prompt1 = Prompt::factory()->create(['user_id' => $user->id]);
    $workbook1 = Workbook::factory()->create(['user_id' => $user->id, 'prompt_id' => $prompt1->id]);

    // assert
    $this->actingAs($user)->get('/workbook')->assertSeeText($workbook1->title);
    $this->actingAs($user)->get('/workbook')->assertSeeText($prompt1->title);
});


test("user has one workbook even when AI is set to private", function () {
    // assign
    $user = User::factory()->create();
    $user2 = User::factory()->create();
    $prompt1 = Prompt::factory()->create(['user_id' => $user2->id]);
    $workbook1 = Workbook::factory()->create(['user_id' => $user->id, 'prompt_id' => $prompt1->id]);
    
    // action
    $prompt1->is_private = true;
    $prompt1->save();

    // assert
    $this->actingAs($user)->get('/workbook')->assertSeeText($workbook1->title);
    $this->actingAs($user)->get('/workbook')->assertDontSeeText($prompt1->title);
});

