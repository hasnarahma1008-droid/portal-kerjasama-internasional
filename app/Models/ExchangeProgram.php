<?php

namespace App\Models;

use App\Support\MediaStorage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExchangeProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'agreement_id',
        'title',
        'slug',
        'partner_university',
        'country',
        'direction',
        'program_type',
        'semester_period',
        'quota',
        'deadline_date',
        'status',
        'excerpt',
        'description',
        'requirements',
        'registration_url',
        'image_path',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'deadline_date' => 'date',
            'quota' => 'integer',
        ];
    }

    public function agreement(): BelongsTo
    {
        return $this->belongsTo(Agreement::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getImageUrlAttribute(): ?string
    {
        return MediaStorage::url($this->image_path);
    }

    public function getDirectionLabelAttribute(): string
    {
        return $this->direction === 'inbound' ? 'Inbound' : 'Outbound';
    }

    public function getProgramTypeLabelAttribute(): string
    {
        return match ($this->program_type) {
            'student_exchange' => 'Student Exchange',
            'faculty_exchange' => 'Faculty Exchange',
            'short_course' => 'Short Course',
            'joint_degree' => 'Joint Degree',
            default => ucwords(str_replace('_', ' ', $this->program_type)),
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'dibuka' => 'Dibuka',
            'segera' => 'Segera Dibuka',
            'ditutup' => 'Ditutup',
            default => ucfirst($this->status),
        };
    }
}
