<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'no_telepon',
        'no_telp',
        'password',
        'role',
        'nama_resto',
        'alamat_resto',
        'rating',
        'gambar',
        'alamat',
        'loc_detail',
        'vehicle_type',
        'jarak',
        'latitude',
        'longitude',
        'point',
        'food_saved',
        'setuju_tukar_point',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function kontribusi()
    {
        return $this->hasOne(Kontribusi::class);
    }

    public function penukaranPoints()
    {
        return $this->hasMany(PenukaranPoin::class);
    }

    public function daftarMakanans()
    {
        return $this->hasMany(DaftarMakanan::class, 'penjual_id');
    }

    /**
     * Hitung jarak (km) dari user ini ke user lain menggunakan rumus Haversine.
     */
    public function distanceKmTo(?User $other): ?float
    {
        if (
            !$other ||
            $this->latitude === null || $this->longitude === null ||
            $other->latitude === null || $other->longitude === null
        ) {
            return null;
        }

        $earthRadiusKm = 6371.0;
        $latFrom = deg2rad((float) $this->latitude);
        $lonFrom = deg2rad((float) $this->longitude);
        $latTo = deg2rad((float) $other->latitude);
        $lonTo = deg2rad((float) $other->longitude);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(
            pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)
        ));

        return round($earthRadiusKm * $angle, 1);
    }
}
