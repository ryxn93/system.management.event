<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Peserta;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_event',
        'kategori',
        'tanggal_mulai',
        'tanggal_selesai',
        'lokasi',
        'kuota',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    // CONSTANT STATUS
    public const STATUS_DRAFT = 'draft';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_COMPLETED = 'completed';

    // CONSTANT KATEGORI
    public const KATEGORI_SEMINAR = 'Seminar';
    public const KATEGORI_WORKSHOP = 'Workshop';
    public const KATEGORI_WEBINAR = 'Webinar';
    public const KATEGORI_KONSER = 'Konser';

    public const KATEGORI_OPTIONS = [
        self::KATEGORI_SEMINAR,
        self::KATEGORI_WORKSHOP,
        self::KATEGORI_WEBINAR,
        self::KATEGORI_KONSER,
    ];

    // Accessor: badge class untuk status
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_ACTIVE => 'badge-soft-success',
            self::STATUS_COMPLETED => 'badge-soft-secondary',
            default => 'badge-soft-warning',
        };
    }

    // Accessor: label status
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_ACTIVE => 'Aktif',
            self::STATUS_COMPLETED => 'Selesai',
            default => 'Draft',
        };
    }

    public function peserta()
    {
        return $this->hasMany(Peserta::class);
    }

    // Helper untuk hitung jumlah peserta
    public function getPesertaCountAttribute()
    {
        return $this->peserta()->count();
    }
}
