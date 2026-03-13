<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;      

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_id',
        'costume_id',
        'tanggal_pinjam',
        'durasi',
        'tanggal_kembali',
        'tanggal_ready',
        'status',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function costume()
    {
        return $this->belongsTo(Costume::class, 'costume_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected static function booted()
    {
        static::creating(function ($rental) {

            $tanggalKembali = Carbon::parse($rental->tanggal_pinjam)
                ->addDays($rental->durasi);

            $tanggalReady = $tanggalKembali
                ->copy()
                ->addDays(2);

            $rental->tanggal_kembali = $tanggalKembali;
            $rental->tanggal_ready = $tanggalReady;
            $rental->status = 'dipinjam';

            // Cek Bentrok dengan rental lain (overlap range)
            $bentrok = Rental::where('costume_id', $rental->costume_id)
                ->where(function ($q) use ($rental) {
                    $q->where('tanggal_pinjam', '<=', $rental->tanggal_ready)
                        ->where('tanggal_ready', '>=', $rental->tanggal_pinjam);
                })
                ->exists();

            if ($bentrok) {
                throw new \Exception('Kostum sedang tidak tersedia di tanggal tersebut');
            }
        });
    }

    public function getStatusRentalAttribute()
    {
        $today = now();

        if ($today->lt($this->tanggal_kembali)) {
            return 'dipinjam';
        }

        if ($today->lt($this->tanggal_ready)) {
            return 'cleaning';
        }

        return 'selesai';
    }
}
