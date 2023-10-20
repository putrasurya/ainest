<?php

use App\Livewire\Layouts\SearchBar;
use App\Livewire\Lists;
use App\Models\Prompt;
use App\Models\PromptFavorite;
use App\Models\PromptMetrics;
use App\Models\PromptTags;
use App\Models\Tags;
use App\Models\User;
use Illuminate\Support\Carbon;
use Livewire\Livewire;

/**
 * Testing visibility of prompts in lists page for all cases
 */

test("explore page should show placeholder when there is no prompts", function () {
    // assign
    $user = User::factory()->create();

    // assert
    $this->actingAs($user)->get('/explore')->assertSeeText('No Data');
});

test("user my prompts page should show placeholder when there is no prompts", function () {
    // assign
    $user = User::factory()->create();

    // assert
    $this->actingAs($user)->get('/my')->assertSeeText('No Data');
});

test("tags prompts page should show placeholder when there is no prompts", function () {
    // assign
    $user = User::factory()->create();

    // assert
    $this->actingAs($user)->get('/favorite')->assertSeeText('No Data');
});

test("user favorite prompts page should show placeholder when there is no prompts", function () {
    // assign
    $user = User::factory()->create();

    // assert
    $this->actingAs($user)->get('/explore/tags/promptforge')->assertSeeText('No Data');
});


test("explore page should show prompts list when there prompts available", function () {
    // assign
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();
    $prompt1 = Prompt::factory()->create(['user_id' => $user1->id]);
    $prompt2 = Prompt::factory()->create(['user_id' => $user2->id]);

    // assert
    $this->actingAs($user1)->get('/explore')->assertSeeText($prompt1->title);
    $this->actingAs($user1)->get('/explore')->assertSeeText($prompt2->title);
});

test("user my prompts page should show prompts list when there prompts available", function () {
    // assign
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();
    $prompt1 = Prompt::factory()->create(['user_id' => $user1->id]);
    $prompt2 = Prompt::factory()->create(['user_id' => $user2->id]);

    // assert
    $this->actingAs($user1)->get('/my')->assertSeeText($prompt1->title);
    $this->actingAs($user2)->get('/my')->assertSeeText($prompt2->title);
});

test("user my prompts page should not show other user prompts list", function () {
    // assign
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();
    $prompt1 = Prompt::factory()->create(['user_id' => $user1->id]);
    $prompt2 = Prompt::factory()->create(['user_id' => $user2->id]);

    // assert
    $this->actingAs($user1)->get('/my')->assertDontSeeText($prompt2->title);
    $this->actingAs($user2)->get('/my')->assertDontSeeText($prompt1->title);
});

test("tags prompts page should show prompts list when there prompts available", function () {
    // assign
    $user = User::factory()->create();
    $prompt1 = Prompt::factory()->create(['user_id' => $user->id]);
    $prompt2 = Prompt::factory()->create(['user_id' => $user->id]);
    $tag1 = Tags::create(['tag' => 'cool']);
    $tag2 = Tags::create(['tag' => 'great']);
    PromptTags::create(['prompt_id' => $prompt1->id, 'tag_id' => $tag1->id]);
    PromptTags::create(['prompt_id' => $prompt2->id, 'tag_id' => $tag2->id]);

    // assert
    $this->actingAs($user)->get('/explore/tags/cool')->assertSeeText($prompt1->title);
    $this->actingAs($user)->get('/explore/tags/great')->assertSeeText($prompt2->title);
    $this->actingAs($user)->get('/explore/tags/cool')->assertDontSeeText($prompt2->title);
    $this->actingAs($user)->get('/explore/tags/great')->assertDontSeeText($prompt1->title);
});

test("user favorite prompts page should show prompts list when there prompts available", function () {
    // assign
    $user = User::factory()->create();
    $prompt1 = Prompt::factory()->create(['user_id' => $user->id]);
    $prompt2 = Prompt::factory()->create(['user_id' => $user->id]);
    PromptFavorite::create(['user_id' => $user->id, 'prompt_id' => $prompt1->id]);

    // assert
    $this->actingAs($user)->get('/favorite')->assertSeeText($prompt1->title);
    $this->actingAs($user)->get('/favorite')->assertDontSeeText($prompt2->title);
});

/**
 * Testing prompts sorting, and should apply for all lists pages
 */

test("by default it is sorted by the newest", function () {
    // assign
    $user = User::factory()->create();
    $tag = Tags::create(['tag' => 'promptforge']);
    $prompt1 = Prompt::factory()->create(['user_id' => $user->id]);
    $prompt2 = Prompt::factory()->create(['user_id' => $user->id]);
    $prompt3 = Prompt::factory()->create(['user_id' => $user->id]);
    $prompt4 = Prompt::factory()->create(['user_id' => $user->id]);
    $prompt5 = Prompt::factory()->create(['user_id' => $user->id]);
    PromptFavorite::create(['user_id' => $user->id, 'prompt_id' => $prompt1->id]);
    PromptFavorite::create(['user_id' => $user->id, 'prompt_id' => $prompt2->id]);
    PromptFavorite::create(['user_id' => $user->id, 'prompt_id' => $prompt3->id]);
    PromptFavorite::create(['user_id' => $user->id, 'prompt_id' => $prompt4->id]);
    PromptFavorite::create(['user_id' => $user->id, 'prompt_id' => $prompt5->id]);
    PromptTags::create(['tag_id' => $tag->id, 'prompt_id' => $prompt1->id]);
    PromptTags::create(['tag_id' => $tag->id, 'prompt_id' => $prompt2->id]);
    PromptTags::create(['tag_id' => $tag->id, 'prompt_id' => $prompt3->id]);
    PromptTags::create(['tag_id' => $tag->id, 'prompt_id' => $prompt4->id]);
    PromptTags::create(['tag_id' => $tag->id, 'prompt_id' => $prompt5->id]);

    // action
    $should_see_in_order = [
        $prompt1->title,
        $prompt2->title,
        $prompt3->title,
        $prompt4->title,
        $prompt5->title,
    ];

    // assert
    $this->actingAs($user)->get('/my')->assertSeeTextInOrder($should_see_in_order);
    $this->actingAs($user)->get('/favorite')->assertSeeTextInOrder($should_see_in_order);
    $this->actingAs($user)->get('/explore')->assertSeeTextInOrder($should_see_in_order);
    $this->actingAs($user)->get('/explore/tags/promptforge')->assertSeeTextInOrder($should_see_in_order);
});

test("sorting by the latest used", function () {
    // assign
    $user = User::factory()->create();
    $tag = Tags::create(['tag' => 'promptforge']);
    $prompt1 = Prompt::factory()->create(['user_id' => $user->id]);
    $prompt2 = Prompt::factory()->create(['user_id' => $user->id]);
    $prompt3 = Prompt::factory()->create(['user_id' => $user->id]);
    $prompt4 = Prompt::factory()->create(['user_id' => $user->id]);
    $prompt5 = Prompt::factory()->create(['user_id' => $user->id]);
    PromptFavorite::create(['user_id' => $user->id, 'prompt_id' => $prompt1->id]);
    PromptFavorite::create(['user_id' => $user->id, 'prompt_id' => $prompt2->id]);
    PromptFavorite::create(['user_id' => $user->id, 'prompt_id' => $prompt3->id]);
    PromptFavorite::create(['user_id' => $user->id, 'prompt_id' => $prompt4->id]);
    PromptFavorite::create(['user_id' => $user->id, 'prompt_id' => $prompt5->id]);
    PromptTags::create(['tag_id' => $tag->id, 'prompt_id' => $prompt1->id]);
    PromptTags::create(['tag_id' => $tag->id, 'prompt_id' => $prompt2->id]);
    PromptTags::create(['tag_id' => $tag->id, 'prompt_id' => $prompt3->id]);
    PromptTags::create(['tag_id' => $tag->id, 'prompt_id' => $prompt4->id]);
    PromptTags::create(['tag_id' => $tag->id, 'prompt_id' => $prompt5->id]);
    PromptMetrics::create(['latest_used_timestamp' => Carbon::now()->subMinutes(4), 'prompt_id' => $prompt1->id]);
    PromptMetrics::create(['latest_used_timestamp' => Carbon::now()->subMinutes(5), 'prompt_id' => $prompt2->id]);
    PromptMetrics::create(['latest_used_timestamp' => Carbon::now()->subMinutes(6), 'prompt_id' => $prompt3->id]);
    PromptMetrics::create(['latest_used_timestamp' => Carbon::now()->subMinutes(3), 'prompt_id' => $prompt4->id]);
    PromptMetrics::create(['latest_used_timestamp' => Carbon::now()->subMinutes(2), 'prompt_id' => $prompt5->id]);

    // action
    $should_see_in_order = [
        $prompt5->title,
        $prompt4->title,
        $prompt1->title,
        $prompt2->title,
        $prompt3->title,
    ];

    // assert
    Livewire::actingAs($user)->test(Lists::class, ['route_name' => 'lists.my', 'filter' => 'latest_used'])->assertSeeTextInOrder($should_see_in_order);
    Livewire::actingAs($user)->test(Lists::class, ['route_name' => 'lists.explore', 'filter' => 'latest_used'])->assertSeeTextInOrder($should_see_in_order);
    Livewire::actingAs($user)->test(Lists::class, ['route_name' => 'lists.favorite', 'filter' => 'latest_used'])->assertSeeTextInOrder($should_see_in_order);
    Livewire::actingAs($user)->test(Lists::class, ['route_name' => 'lists.explore.tags', 'filter' => 'latest_used', 'tag' => 'promptforge'])->assertSeeTextInOrder($should_see_in_order);
});

test("sorting by the most favorite", function () {
    // assign
    $user = User::factory()->create();
    $tag = Tags::create(['tag' => 'promptforge']);
    $prompt1 = Prompt::factory()->create(['user_id' => $user->id]);
    $prompt2 = Prompt::factory()->create(['user_id' => $user->id]);
    $prompt3 = Prompt::factory()->create(['user_id' => $user->id]);
    $prompt4 = Prompt::factory()->create(['user_id' => $user->id]);
    $prompt5 = Prompt::factory()->create(['user_id' => $user->id]);
    PromptFavorite::create(['user_id' => $user->id, 'prompt_id' => $prompt1->id]);
    PromptFavorite::create(['user_id' => $user->id, 'prompt_id' => $prompt2->id]);
    PromptFavorite::create(['user_id' => $user->id, 'prompt_id' => $prompt3->id]);
    PromptFavorite::create(['user_id' => $user->id, 'prompt_id' => $prompt4->id]);
    PromptFavorite::create(['user_id' => $user->id, 'prompt_id' => $prompt5->id]);
    PromptTags::create(['tag_id' => $tag->id, 'prompt_id' => $prompt1->id]);
    PromptTags::create(['tag_id' => $tag->id, 'prompt_id' => $prompt2->id]);
    PromptTags::create(['tag_id' => $tag->id, 'prompt_id' => $prompt3->id]);
    PromptTags::create(['tag_id' => $tag->id, 'prompt_id' => $prompt4->id]);
    PromptTags::create(['tag_id' => $tag->id, 'prompt_id' => $prompt5->id]);
    PromptMetrics::create(['total_favorite' => 3, 'prompt_id' => $prompt1->id]);
    PromptMetrics::create(['total_favorite' => 4, 'prompt_id' => $prompt2->id]);
    PromptMetrics::create(['total_favorite' => 5, 'prompt_id' => $prompt3->id]);
    PromptMetrics::create(['total_favorite' => 1, 'prompt_id' => $prompt4->id]);
    PromptMetrics::create(['total_favorite' => 2, 'prompt_id' => $prompt5->id]);

    // action
    $should_see_in_order = [
        $prompt3->title,
        $prompt2->title,
        $prompt1->title,
        $prompt5->title,
        $prompt4->title,
    ];

    // assert
    Livewire::actingAs($user)->test(Lists::class, ['route_name' => 'lists.my', 'filter' => 'most_favorite'])->assertSeeTextInOrder($should_see_in_order);
    Livewire::actingAs($user)->test(Lists::class, ['route_name' => 'lists.explore', 'filter' => 'most_favorite'])->assertSeeTextInOrder($should_see_in_order);
    Livewire::actingAs($user)->test(Lists::class, ['route_name' => 'lists.favorite', 'filter' => 'most_favorite'])->assertSeeTextInOrder($should_see_in_order);
    Livewire::actingAs($user)->test(Lists::class, ['route_name' => 'lists.explore.tags', 'filter' => 'most_favorite', 'tag' => 'promptforge'])->assertSeeTextInOrder($should_see_in_order);
});

/**
 * Search feature testing
 */

test("search should show no results", function () {
    // assign
    $user = User::factory()->create();

    // action
    $should_see_in_order = [
        'Tags',
        'No result',
        'Prompts',
        'No result'
    ];

    // assert
    Livewire::actingAs($user)->test(SearchBar::class, ['search' => 'Prompt'])->assertSeeTextInOrder($should_see_in_order);
});

test("search should show results", function () {
    // assign
    $user = User::factory()->create();
    $tag = Tags::create(['tag' => 'awesome']);
    $prompt1 = Prompt::factory()->create(['user_id' => $user->id, 'title' => 'Awesome AI']);
    $prompt2 = Prompt::factory()->create(['user_id' => $user->id, 'title' => 'Not awes some']);
    $prompt3 = Prompt::factory()->create(['user_id' => $user->id, 'title' => 'My prompt']);
    $prompt4 = Prompt::factory()->create(['user_id' => $user->id, 'title' => 'I like zoo']);
    $prompt5 = Prompt::factory()->create(['user_id' => $user->id, 'title' => 'Blogging idea']);
    PromptTags::create(['tag_id' => $tag->id, 'prompt_id' => $prompt1->id]);
    PromptTags::create(['tag_id' => $tag->id, 'prompt_id' => $prompt2->id]);

    // assert
    Livewire::actingAs($user)->test(SearchBar::class, ['search' => 'awes'])->assertSeeText('awesome');
    Livewire::actingAs($user)->test(SearchBar::class, ['search' => 'awes'])->assertSeeText($prompt1->title);
    Livewire::actingAs($user)->test(SearchBar::class, ['search' => 'awes'])->assertSeeText($prompt2->title);
    Livewire::actingAs($user)->test(SearchBar::class, ['search' => 'awes'])->assertDontSeeText($prompt3->title);
    Livewire::actingAs($user)->test(SearchBar::class, ['search' => 'awes'])->assertDontSeeText($prompt4->title);
    Livewire::actingAs($user)->test(SearchBar::class, ['search' => 'awes'])->assertDontSeeText($prompt5->title);
});
