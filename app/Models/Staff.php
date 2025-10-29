<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Staff extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'bio',
        'role',
        'specialization',
        'commission_rate',
        'hourly_rate',
        'employee_id',
        'hire_date',
        'termination_date',
        'emergency_contact_name',
        'emergency_contact_phone',
        'address',
        'social_security',
        'skills',
        'availability',
        'is_active',
        'can_book_appointments',
        'can_manage_inventory',
        'can_manage_finances',
        'can_manage_staff',
        // Apprenticeship fields
        'hometown',
        'parent_guardian_name',
        'parent_guardian_phone',
        'parent_guardian_address',
        'education_level',
        'apprenticeship_duration',
        'apprenticeship_services',
        'apprenticeship_start_date',
        'apprenticeship_end_date',
        'apprenticeship_goals',
        'previous_experience',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'skills' => 'array',
        'availability' => 'array',
        'apprenticeship_services' => 'array',
        'is_active' => 'boolean',
        'can_book_appointments' => 'boolean',
        'can_manage_inventory' => 'boolean',
        'can_manage_finances' => 'boolean',
        'can_manage_staff' => 'boolean',
        'hire_date' => 'date',
        'termination_date' => 'date',
        'apprenticeship_start_date' => 'date',
        'apprenticeship_end_date' => 'date',
        'commission_rate' => 'decimal:2',
        'hourly_rate' => 'decimal:2',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::created(function ($staff) {
            if (empty($staff->employee_id)) {
                $staff->employee_id = 'SJINK' . str_pad($staff->id, 4, '0', STR_PAD_LEFT);
                $staff->save();
            }
        });
    }

    /**
     * Get the portfolio images for this staff member (if they're an artist).
     */
    public function portfolioImages(): HasMany
    {
        return $this->hasMany(PortfolioImage::class, 'staff_id');
    }

    /**
     * Get the bookings for this staff member.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'staff_id');
    }

    public function payslips(): HasMany
    {
        return $this->hasMany(Payslip::class);
    }

    /**
     * Scope a query to only include active staff.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include artists.
     */
    public function scopeArtists($query)
    {
        return $query->where('role', 'artist');
    }

    /**
     * Scope a query to only include staff who can book appointments.
     */
    public function scopeCanBookAppointments($query)
    {
        return $query->where('can_book_appointments', true);
    }

    /**
     * Get the role display name.
     */
    public function getRoleDisplayAttribute(): string
    {
        return match($this->role) {
            'artist' => 'Tattoo Artist',
            'receptionist' => 'Receptionist',
            'manager' => 'Manager',
            'assistant' => 'Assistant',
            'apprentice' => 'Apprentice',
            'other' => 'Other',
            default => ucfirst($this->role),
        };
    }

    /**
     * Get the status badge color.
     */
    public function getStatusColorAttribute(): string
    {
        if (!$this->is_active) {
            return 'red';
        }
        
        return match($this->role) {
            'artist' => 'blue',
            'receptionist' => 'green',
            'manager' => 'purple',
            'assistant' => 'yellow',
            'apprentice' => 'orange',
            'other' => 'gray',
            default => 'gray',
        };
    }

    /**
     * Check if this staff member is an artist.
     */
    public function isArtist(): bool
    {
        return $this->role === 'artist';
    }

    /**
     * Check if this staff member can manage other staff.
     */
    public function canManageStaff(): bool
    {
        return $this->can_manage_staff || $this->role === 'manager';
    }

    /**
     * Get the full name with role.
     */
    public function getFullNameWithRoleAttribute(): string
    {
        return "{$this->name} ({$this->role_display})";
    }
}