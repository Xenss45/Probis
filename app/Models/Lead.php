<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lead extends Model
{
    use HasFactory;

    public const STATUS_BARU = 'baru';
    public const STATUS_VALID = 'valid';
    public const STATUS_TIDAK_VALID = 'tidak_valid';
    public const STATUS_DUPLIKAT = 'duplikat';
    public const STATUS_DIARSIPKAN = 'diarsipkan';
    public const STATUS_SUDAH_DIHUBUNGI = 'sudah_dihubungi';

    protected $fillable = [
        'name',
        'phone',
        'phone_normalized',
        'email',
        'prodi',
        'source',
        'status',
        'validated_at',
        'contacted_at',
        'contacted_by',
        'response_minutes',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'validated_at' => 'datetime',
            'contacted_at' => 'datetime',
        ];
    }

    public function contactedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'contacted_by');
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(LeadStatusLog::class);
    }
}
