<?php

namespace App\Models;

use App\Support\MediaStorage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Agreement extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_number',
        'title',
        'slug',
        'partner_name',
        'country',
        'scope',
        'document_type',
        'focus_area',
        'signed_date',
        'start_date',
        'end_date',
        'status',
        'summary',
        'document_url',
        'image_path',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'signed_date' => 'date',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function exchangePrograms(): HasMany
    {
        return $this->hasMany(ExchangeProgram::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        return MediaStorage::url($this->image_path);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'aktif' => 'Aktif',
            'akan_berakhir' => 'Akan Berakhir',
            'berakhir' => 'Berakhir',
            default => ucfirst($this->status),
        };
    }

    public function getScopeLabelAttribute(): string
    {
        return $this->scope === 'nasional' ? 'Nasional' : 'Internasional';
    }
}
