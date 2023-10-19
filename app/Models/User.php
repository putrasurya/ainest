<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Actions\MembershipUsageHasReachLimit;
use App\Models\Scopes\ActiveMembershipPlanScope;
use App\Models\Traits\HasDateFormat;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;
    use HasDateFormat;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    public function prompts(): HasMany
    {
        return $this->hasMany(Prompt::class)->with('author');
    }

    public function favorites(): BelongsToMany
    {
        return $this->belongsToMany(Prompt::class, 'prompt_favorite', 'user_id', 'prompt_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tags::class, 'tags_saved', 'user_id', 'tag_id');
    }

    public function followings(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_follows', 'follower_id', 'user_id');
    }

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_follows', 'user_id', 'follower_id');
    }

    public function membership(): HasOne
    {
        return $this->hasOne(MembershipUserPlan::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(MembershipUserInvoice::class)->orderBy('payment_date', 'desc');
    }

    public function roles(): HasManyThrough
    {
        return $this->hasManyThrough(Role::class, UserRole::class, 'user_id', 'id', 'id', 'role_id');
    }

    public function state(): HasOne
    {
        return $this->hasOne(UserState::class)->withDefault([
            'navigation_maximize' => true,
            'dark_mode' => false
        ]);
    }

    public function is_following(User $user): bool
    {
        return $this->followings()->where([
                'user_id' => $user->id,
                'follower_id' => $this->id])
            ->exists();
    }

    public function is_tags_saved(Tags $tag): bool
    {
        return $this->tags()->where([
            'user_id' => $this->id,
            'tag_id' => $tag->id
        ])->exists();
    }

    public function is_membership(): bool
    {
        return $this->membership()->exists();
    }

    public function is_fresh_user(): bool
    {
        return !$this->is_membership() && !$this->invoices()->exists();
    }

    public function is_admin(): bool
    {
        return $this->roles()->where('role', 'admin')->exists();
    }
}
