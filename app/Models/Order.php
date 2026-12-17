<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Order extends Model
{
    public const STATUSES = [
        'baru' => 'Baru',
        'diproses' => 'Diproses',
        'siap' => 'Siap Disajikan',
        'selesai' => 'Selesai',
        'batal' => 'Batal',
    ];

    /** Status berikutnya yang boleh dipilih staf dari status saat ini. */
    public const NEXT = [
        'baru' => ['diproses', 'batal'],
        'diproses' => ['siap', 'batal'],
        'siap' => ['selesai'],
        'selesai' => [],
        'batal' => [],
    ];

    public const PAYMENT_STATUSES = [
        'belum_bayar' => 'Belum Bayar',
        'lunas' => 'Lunas',
        'refund' => 'Dikembalikan',
    ];

    public const PAYMENT_METHODS = [
        'tunai' => 'Tunai',
        'qris' => 'QRIS',
        'debit' => 'Kartu Debit',
    ];

    protected $fillable = ['code', 'token', 'ticket_id', 'customer_name', 'table_number', 'note',
        'status', 'payment_status', 'payment_method', 'paid_at', 'total'];

    protected $casts = ['paid_at' => 'datetime', 'total' => 'integer'];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getPaymentLabelAttribute(): string
    {
        return self::PAYMENT_STATUSES[$this->payment_status] ?? $this->payment_status;
    }

    public function getPaymentMethodLabelAttribute(): ?string
    {
        return $this->payment_method ? (self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method) : null;
    }

    /**
     * Buat pesanan dari daftar [menu_item_id => jumlah].
     * Harga & nama disalin dari menu saat ini agar riwayat tidak berubah jika menu diedit.
     */
    public static function place(array $data, array $quantities): self
    {
        $quantities = array_filter(array_map('intval', $quantities), fn ($q) => $q > 0);

        if (! $quantities) {
            throw ValidationException::withMessages(['items' => 'Pilih minimal satu menu.']);
        }

        $menu = MenuItem::whereIn('id', array_keys($quantities))->where('is_available', true)->get()->keyBy('id');

        if ($menu->count() !== count($quantities)) {
            throw ValidationException::withMessages(['items' => 'Ada menu yang sudah tidak tersedia. Silakan muat ulang halaman.']);
        }

        return DB::transaction(function () use ($data, $quantities, $menu) {
            $today = now()->format('Ymd');
            $countToday = static::whereDate('created_at', today())->lockForUpdate()->count();

            $order = static::create([
                'code' => 'ORD-'.$today.'-'.str_pad($countToday + 1, 3, '0', STR_PAD_LEFT),
                'token' => Str::random(32),
                'ticket_id' => $data['ticket_id'] ?? null,
                'customer_name' => $data['customer_name'],
                'table_number' => $data['table_number'] ?? null,
                'note' => $data['note'] ?? null,
            ]);

            foreach ($quantities as $id => $qty) {
                $item = $menu[$id];
                $order->items()->create([
                    'menu_item_id' => $item->id,
                    'name' => $item->name,
                    'price' => $item->price,
                    'quantity' => $qty,
                    'subtotal' => $item->price * $qty,
                ]);
            }

            $order->update(['total' => $order->items()->sum('subtotal')]);

            return $order;
        });
    }
}
