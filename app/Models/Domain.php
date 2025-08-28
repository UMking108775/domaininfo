<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Domain extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'domain_name',
        'expiry_date',
        'status',
        'days_until_expiry',
        'registrar',
        'creation_date',
        'domain_age',
        'ip_address',
        'name_servers',
        'ssl_valid',
        'ssl_issuer',
        'ssl_valid_from',
        'ssl_valid_until',
        'uptime_status',
        'response_time',
        'dns_records',
        'whois_data',
        'email_alerts_enabled',
        'alert_days_before',
        'last_alert_sent',
    ];

    protected $casts = [
        'expiry_date' => 'datetime',
        'creation_date' => 'datetime',
        'ssl_valid_from' => 'datetime',
        'ssl_valid_until' => 'datetime',
        'days_until_expiry' => 'integer',
        'ssl_valid' => 'boolean',
        'dns_records' => 'array',
        'whois_data' => 'array',
        'email_alerts_enabled' => 'boolean',
        'alert_days_before' => 'integer',
        'last_alert_sent' => 'datetime',
    ];

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'active' => 'text-green-600',
            'expiring_soon' => 'text-yellow-600',
            'expired' => 'text-red-600',
            default => 'text-gray-600',
        };
    }

    public function getStatusBadgeColorAttribute()
    {
        return match($this->status) {
            'active' => 'bg-green-100 text-green-800',
            'expiring_soon' => 'bg-yellow-100 text-yellow-800',
            'expired' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Calculate days until expiry dynamically
     */
    public function getDaysUntilExpiryAttribute($value)
    {
        if ($this->expiry_date) {
            return (int) now()->diffInDays($this->expiry_date, false);
        }
        return $value;
    }

    /**
     * Update the stored days_until_expiry value
     */
    public function updateDaysUntilExpiry()
    {
        if ($this->expiry_date) {
            $this->days_until_expiry = (int) now()->diffInDays($this->expiry_date, false);
            $this->save();
        }
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'id';
    }
}
