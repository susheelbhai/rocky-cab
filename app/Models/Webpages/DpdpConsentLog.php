<?php

namespace App\Models\Webpages;

use App\Models\Model;
use Database\Factories\Webpages\DpdpConsentLogFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DpdpConsentLog extends Model
{
    use HasFactory;

    protected $table = 'dpdp_consent_logs';

    protected $fillable = [
        'purposes',
        'ip_hash',
        'user_agent',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'purposes' => 'array',
    ];

    protected static function newFactory(): DpdpConsentLogFactory
    {
        return DpdpConsentLogFactory::new();
    }
}
