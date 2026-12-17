<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Ticket extends Model
{
    public const MENUNGGU = 'menunggu';
    public const DIPANGGIL = 'dipanggil';
    public const SELESAI = 'selesai';
    public const BATAL = 'batal';
    public const DILEWATI = 'dilewati';

    public const STATUSES = [
        self::MENUNGGU => 'Menunggu',
        self::DIPANGGIL => 'Dipanggil',
        self::SELESAI => 'Selesai',
        self::BATAL => 'Batal',
        self::DILEWATI => 'Dilewati',
    ];

    /** Aksi staf: nama aksi => [status asal yang diizinkan, status tujuan]. */
    public const ACTIONS = [
        'panggil' => [[self::MENUNGGU], self::DIPANGGIL],
        'selesai' => [[self::DIPANGGIL], self::SELESAI],
        'lewati' => [[self::DIPANGGIL], self::DILEWATI],
        'panggil-ulang' => [[self::DILEWATI], self::DIPANGGIL],
    ];

    protected $fillable = ['category_id', 'queue_date', 'number', 'name', 'party_size', 'phone', 'status', 'token'];

    protected $casts = [
        'queue_date' => 'date',
        'called_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function orders(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }


    public function getCodeAttribute(): string
    {
        return $this->category->prefix.'-'.str_pad($this->number, 3, '0', STR_PAD_LEFT);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function scopeToday($query)
    {
        return $query->whereDate('queue_date', today());
    }

    /** Jumlah antrian menunggu di depan tiket ini (kategori & tanggal sama). */
    public function aheadCount(): int
    {
        if ($this->status !== self::MENUNGGU) {
            return 0;
        }

        return static::where('category_id', $this->category_id)
            ->whereDate('queue_date', $this->queue_date)
            ->where('status', self::MENUNGGU)
            ->where('number', '<', $this->number)
            ->count();
    }

    /** Buat tiket baru dengan nomor urut harian per kategori. */
    public static function issue(array $data): self
    {
        $category = Category::forPartySize((int) $data['party_size']);
        abort_if(! $category, 422, 'Tidak ada kategori untuk jumlah orang tersebut.');

        return DB::transaction(function () use ($data, $category) {
            $today = today()->toDateString();
            $last = static::where('category_id', $category->id)
                ->whereDate('queue_date', $today)
                ->lockForUpdate()
                ->max('number');

            return static::create([
                'category_id' => $category->id,
                'queue_date' => $today,
                'number' => ($last ?? 0) + 1,
                'name' => $data['name'],
                'party_size' => $data['party_size'],
                'phone' => $data['phone'] ?? null,
                'status' => self::MENUNGGU,
                'token' => Str::random(32),
            ]);
        });
    }

    public function canDo(string $action): bool
    {
        return isset(self::ACTIONS[$action]) && in_array($this->status, self::ACTIONS[$action][0], true);
    }

    public function apply(string $action): void
    {
        abort_unless($this->canDo($action), 422, 'Aksi tidak valid untuk status saat ini.');

        $to = self::ACTIONS[$action][1];
        $this->status = $to;
        if ($to === self::DIPANGGIL) {
            $this->called_at = now();
        }
        if ($to === self::SELESAI) {
            $this->finished_at = now();
        }
        $this->save();
    }
}
