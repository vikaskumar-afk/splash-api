<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'customer_role_id',
        'full_name',
        'addressed_to',
        'age',
        'pronouned_as',
        'profile_pic_url',
        'contact_number',
        'contact_email',
        'notification',
        'data_access',
        'onboarding_step',
        'is_onboarding_completed',
    ];

    protected $casts = [
        'notification' => 'boolean',
        'data_access' => 'boolean',
        'is_onboarding_completed' => 'boolean',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function customerRole(): BelongsTo
    {
        return $this->belongsTo(CustomerRole::class);
    }
}
