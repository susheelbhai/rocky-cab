<?php

namespace App\Models\Webpages;

use App\Models\Model;
use Database\Factories\Webpages\PageDpdpFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PageDpdp extends Model
{
    use HasFactory;

    public const COOKIE_NAME = 'dpdp_consent';

    protected $table = 'page_dpdp';

    protected $fillable = [
        'is_active',
        'title',
        'description',
        'data_fiduciary_name',
        'grievance_email',
        'accept_label',
        'reject_label',
        'manage_label',
        'save_label',
        'privacy_url',
        'cookie_expiry_days',
        'purposes',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_active' => true,
        'cookie_expiry_days' => 365,
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'cookie_expiry_days' => 'integer',
        'purposes' => 'array',
    ];

    protected static function newFactory(): PageDpdpFactory
    {
        return PageDpdpFactory::new();
    }

    /**
     * @return array<int, array{key: string, title: string, description: string, required: bool}>
     */
    public static function defaultPurposes(): array
    {
        return [
            [
                'key' => 'necessary',
                'title' => 'Necessary',
                'description' => 'Required for the site to function. Cannot be switched off.',
                'required' => true,
            ],
            [
                'key' => 'functional',
                'title' => 'Functional',
                'description' => 'Remembers your preferences and improves usability.',
                'required' => false,
            ],
            [
                'key' => 'analytics',
                'title' => 'Analytics',
                'description' => 'Helps us understand how visitors use this site.',
                'required' => false,
            ],
            [
                'key' => 'marketing',
                'title' => 'Marketing',
                'description' => 'Used to deliver relevant offers and measure campaigns.',
                'required' => false,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'is_active' => true,
            'title' => 'We value your privacy',
            'description' => 'We process personal data as a Data Fiduciary under India\'s Digital Personal Data Protection Act, 2023. Please review the purposes below and choose which processing you consent to. You may withdraw optional consent at any time.',
            'data_fiduciary_name' => 'Data Fiduciary',
            'grievance_email' => null,
            'accept_label' => 'Accept all',
            'reject_label' => 'Reject optional',
            'manage_label' => 'Manage preferences',
            'save_label' => 'Save preferences',
            'privacy_url' => '/privacy',
            'cookie_expiry_days' => 365,
            'purposes' => self::defaultPurposes(),
        ];
    }
}
