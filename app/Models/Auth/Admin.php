<?php

namespace App\Models\Auth;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\BaseModels\BaseInternalAuthenticatable;
use App\Models\Common\State;
use App\Notifications\Auth\Admin\ResetPasswordNotification;
use Database\Factories\Auth\AdminFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class Admin extends BaseInternalAuthenticatable
{
    use HasFactory, HasRoles, Notifiable;

    protected static function newFactory()
    {
        return AdminFactory::new();
    }

    protected $appends = ['profile_pic', 'profile_pic_converted'];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('profile_pic')
            ->singleFile();
    }

    public function getProfilePicAttribute()
    {
        $media = $this->getFirstMedia('profile_pic');

        return $media ? $media->getUrl() : ($this->avatar ?: '/images/avatar.svg');
    }

    public function getProfilePicConvertedAttribute(): array
    {
        $media = $this->getFirstMedia('profile_pic');
        if (! $media) {
            return [];
        }
        $urls = [];
        foreach ($media->getGeneratedConversions() as $conversionName => $isGenerated) {
            if ($isGenerated) {
                $urls[$conversionName] = $media->getUrl($conversionName);
            }
        }

        return $urls;
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'address',
        'city',
        'state_id',
        'dob',
        'phone',
        'google_id',
        'facebook_id',
        'x_id',
        'linkedin_id',
        'github_id',
        'gitlab_id',
        'bitbucket_id',
        'slack_id',
        'apple_id',
        'amazon_id',
        'avatar',
    ];

    protected $guard_name = 'admin';

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'google_id',
        'facebook_id',
        'x_id',
        'linkedin_id',
        'github_id',
        'gitlab_id',
        'bitbucket_id',
        'slack_id',
        'apple_id',
        'amazon_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }
}
