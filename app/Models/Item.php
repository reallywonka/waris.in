<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Item extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'Elektronik & Gadget Belajar',
        'Buku & Modul',
        'Alat Praktikum',
        'Perlengkapan Kuliah',
        'Alat Tulis & Gambar',
        'Fashion & Jaket',
        'Perlengkapan Kos',
        'Lainnya',
    ];

    public const CONDITIONS = [
        'Baru (Gress)' => 'Belum pernah dibuka/dipakai, segel masih utuh.',
        'Seperti Baru' => 'Hanya dipakai beberapa kali, mulus tanpa cacat.',
        'Bekas Layak Pakai' => 'Fungsi 100% normal, ada tanda pemakaian wajar.',
        'Ada Kekurangan' => 'Ada baret atau fungsi sampingan yang minus tapi masih bisa pakai.',
    ];

    protected $fillable = [
        'user_id',
        'title',
        'category',
        'condition',
        'condition_note',
        'description',
        'mode',
        'price',
        'barter_request',
        'contact_info',
        'meetup_location',
        'time_handover',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ItemImage::class);
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ItemImage::class)->where('is_primary', true);
    }

    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    /**
     * Batasi query hanya untuk barang dari akun pengguna yang aktif (tidak ditangguhkan).
     */
    public function scopeFromActiveUsers($query)
    {
        return $query->whereHas('user', fn ($q) => $q->where('status', 'active'));
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    public function isLocked(): bool
    {
        return $this->status === 'locked';
    }

    public function getFormattedPriceAttribute(): string
    {
        if ($this->mode === 'gratis') {
            return 'Gratis';
        }
        if ($this->mode === 'barter') {
            return 'Barter';
        }

        return 'Rp '.number_format($this->price, 0, ',', '.');
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        $primary = $this->images->firstWhere('is_primary', true) ?? $this->images->first();
        if ($primary && ! empty($primary->image_path)) {
            if (str_starts_with($primary->image_path, 'http://') || str_starts_with($primary->image_path, 'https://')) {
                return $primary->image_path;
            }
            if (str_starts_with($primary->image_path, 'images/')) {
                return asset($primary->image_path);
            }

            return asset('storage/'.$primary->image_path);
        }

        return asset('images/placeholders/default.svg');
    }

    /**
     * Hapus file foto barang yang tersimpan di public storage.
     */
    public function deleteStoredImages(): void
    {
        $this->loadMissing('images');

        foreach ($this->images as $img) {
            $path = $img->image_path;
            if (
                $path
                && ! str_starts_with($path, 'images/')
                && ! str_starts_with($path, 'http://')
                && ! str_starts_with($path, 'https://')
            ) {
                Storage::disk('public')->delete($path);
            }
        }
    }
}
