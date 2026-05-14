<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScholarshipApplication extends Model
{
    /** @use HasFactory<\Database\Factories\ScholarshipApplicationFactory> */
    use HasFactory;

    protected $table = 'scholarship_applications';

    protected $fillable = [
        'user_id',
        'scholarship_id',
        'status',
        'application_letter',
        'reviewed_by',
        'reviewed_at',
        'applicant_name',
        'applicant_email',
        'applicant_phone',
        'applicant_address',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scholarship()
    {
        return $this->belongsTo(Scholarship::class);
    }

    public function reviewedBy()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
