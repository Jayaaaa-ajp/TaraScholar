<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    /** @use HasFactory<\Database\Factories\ScholarshipFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'amount',
        'provider',
        'requirements',
        'application_deadline',
        'status',
        'url',
        'photo',
    ];

    protected function casts(): array
    {
        return [
            'application_deadline' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public function applications()
    {
        return $this->hasMany(ScholarshipApplication::class);
    }

    public function applicants()
    {
        return $this->belongsToMany(User::class, 'scholarship_applications')
                    ->withPivot('status', 'created_at', 'reviewed_at')
                    ->withTimestamps();
    }

    public function approvedApplications()
    {
        return $this->applications()->where('status', 'approved');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getAverageRating()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    public function getReviewCount()
    {
        return $this->reviews()->count();
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && now()->isBefore($this->application_deadline);
    }
}
