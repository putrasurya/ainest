<?php

use App\Livewire\User\FollowButton;
use App\Livewire\User\Follower;
use App\Livewire\User\Following;
use App\Livewire\User\Profile;
use App\Livewire\User\PurchaseHistory;
use App\Models\User;
use Livewire\Livewire;

test("testing user profile home page contain correct component", function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get("/u/$user->username")
        ->assertSeeLivewire(Profile::class);
});

test("testing user profile following page contain correct component", function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get("/u/$user->username/following")
        ->assertSeeLivewire(Profile::class)
        ->assertSeeLivewire(Following::class);
});

test("testing user profile follower page contain correct component", function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get("/u/$user->username/follower")
        ->assertSeeLivewire(Profile::class)
        ->assertSeeLivewire(Follower::class);
});

test("testing user profile purchase page contain correct component", function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get("/u/$user->username/purchase")
        ->assertSeeLivewire(Profile::class)
        ->assertSeeLivewire(PurchaseHistory::class);
});

test("testing user profile contain placeholder when have no data", function () {
    // assign
    $user = User::factory()->create();

    // assert
    $this->actingAs($user)->get("/u/$user->username")->assertSee('This user does not have any prompts');
    $this->actingAs($user)->get("/u/$user->username/following")->assertSee('This user does not have any followings');
    $this->actingAs($user)->get("/u/$user->username/follower")->assertSee('This user does not have any followers');
    $this->actingAs($user)->get("/u/$user->username/purchase")->assertSee('No Purchase History');
});

test("test user profile purchase history link visibility", function () {
    // assign
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();
    $param1 = ['username' => $user1->username];
    $param2 = ['username' => $user2->username];

    // assert
    $this->actingAs($user1)->get("/u/$user1->username")->assertSee(route('user.profile.purchase', $param1));
    $this->actingAs($user1)->get("/u/$user2->username")->assertDontSee(route('user.profile.purchase', $param1));
    $this->actingAs($user2)->get("/u/$user2->username")->assertSee(route('user.profile.purchase', $param2));
    $this->actingAs($user2)->get("/u/$user1->username")->assertDontSee(route('user.profile.purchase', $param2));
});

test("user should see each other zero following and follower", function () {
    // assign
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    // assert
    $this->actingAs($user1)->get("/u/$user1->username")->assertSeeText('0 Follower')->assertSeeText('0 following');
    $this->actingAs($user2)->get("/u/$user2->username")->assertSeeText('0 Follower')->assertSeeText('0 following');
});

test("user should not see follow button on their own profile", function () {
    // assign
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    // assert
    $this->actingAs($user1)->get("/u/$user1->username")->assertDontSeeLivewire(FollowButton::class);
    $this->actingAs($user2)->get("/u/$user2->username")->assertDontSeeLivewire(FollowButton::class);
});

test("user should see follow button on other user profile", function () {
    // assign
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    // assert
    $this->actingAs($user1)->get("/u/$user2->username")->assertSeeLivewire(FollowButton::class);
    $this->actingAs($user2)->get("/u/$user1->username")->assertSeeLivewire(FollowButton::class);
});

test("user can follow and follower number plus 1 and can see user in the list of follower and following", function () {
    // assign
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    // action
    Livewire::actingAs($user1)->test(FollowButton::class, ['user' => $user2])->call('follow');

    // assert
    $this->actingAs($user1)->get("/u/$user1->username")->assertSeeText('0 Follower')->assertSeeText('1 following');
    $this->actingAs($user2)->get("/u/$user2->username")->assertSeeText('1 Follower')->assertSeeText('0 following');
    $this->actingAs($user1)->get("/u/$user1->username/following" )->assertSeeText($user2->username);
    $this->actingAs($user2)->get("/u/$user2->username/follower")->assertSeeText($user1->username);
});

test("user can unfollow, follower/following number changes, following/follower list changes", function () {
    // assign
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    // action
    Livewire::actingAs($user1)->test(FollowButton::class, ['user' => $user2])->call('follow');
    Livewire::actingAs($user2)->test(FollowButton::class, ['user' => $user1])->call('follow');

    // assert
    $this->actingAs($user1)->get("/u/$user1->username")->assertSeeText('1 Follower')->assertSeeText('1 following');
    $this->actingAs($user2)->get("/u/$user2->username")->assertSeeText('1 Follower')->assertSeeText('1 following');
    $this->actingAs($user1)->get("/u/$user1->username/following" )->assertSeeText($user2->username)->assertSeeText($user1->username);
    $this->actingAs($user2)->get("/u/$user2->username/follower")->assertSeeText($user1->username)->assertSeeText($user2->username);

    // action
    Livewire::actingAs($user1)->test(FollowButton::class, ['user' => $user2])->call('unfollow');

    // assert
    $this->actingAs($user1)->get("/u/$user1->username")->assertSeeText('1 Follower')->assertSeeText('0 following');
    $this->actingAs($user2)->get("/u/$user2->username")->assertSeeText('0 Follower')->assertSeeText('1 following');
    $this->actingAs($user1)->get("/u/$user1->username/following" )->assertDontSeeText($user2->username)->assertSeeText($user1->username);
    $this->actingAs($user2)->get("/u/$user2->username/follower")->assertDontSeeText($user1->username)->assertSeeText($user2->username);
});

test("if user have prompts it should be there in profile home page", function () {
    // assign
    $author = User::factory()->create();
    $user = User::factory()->create();
    $prompt = \App\Models\Prompt::factory()->create([
        'user_id' => $author->id,
        'title' => 'My Prompt #1'
    ]);

    // assert
    $this->actingAs($author)->get("/u/$author->username")->assertSeeText($prompt->title);
    $this->actingAs($user)->get("/u/$author->username")->assertSeeText($prompt->title);
});

