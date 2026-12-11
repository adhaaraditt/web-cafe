<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $table = 'reservasi';

    protected $primaryKey = 'id_reservasi';

    protected $fillable = [
        'user_id',
        'kode_reservasi',
        'nama_pelanggan',
        'email_pelanggan',
        'telepon_pelanggan',
        'jumlah_orang',
        'tanggal_reservasi',
        'jam_reservasi',
        'catatan',
        'nomor_meja',
        'lokasi',
        'item_pesanan',
        'total_harga',
        'jumlah_dp',
        'status_dp',
        'sisa_pembayaran',
        'biaya_pembatalan',
        'status_reservasi',
    ];

    protected $casts = [
        'tanggal_reservasi' => 'date',
        'item_pesanan' => 'array',
        'total_harga' => 'integer',
        'jumlah_dp' => 'integer',
        'sisa_pembayaran' => 'integer',
        'biaya_pembatalan' => 'integer',
    ];

    public function getInitialsAttribute(): string
    {
        return collect(explode(' ', trim($this->nama_pelanggan)))
            ->filter()
            ->take(2)
            ->map(fn (string $word) => strtoupper(substr($word, 0, 1)))
            ->implode('') ?: 'RS';
    }

    public function getDateLabelAttribute(): string
    {
        return $this->tanggal_reservasi->translatedFormat('d F Y');
    }

    public function getTimeLabelAttribute(): string
    {
        return substr((string) $this->jam_reservasi, 0, 5) . ' WIB';
    }

    public function getStatusLabelAttribute(): string
    {
        $label = [
            'pending' => 'Menunggu',
            'confirmed' => 'Dikonfirmasi',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ][$this->status_reservasi] ?? 'Menunggu';

        if ($this->status_reservasi === 'cancelled' && $this->biaya_pembatalan) {
            $label .= ' (Charge Rp ' . number_format($this->biaya_pembatalan, 0, ',', '.') . ')';
        }

        return $label;
    }

    public function getTableLabelAttribute(): ?string
    {
        return $this->nomor_meja ? 'Meja ' . $this->nomor_meja : null;
    }

    public function getLocationLabelAttribute(): string
    {
        return [
            'depok' => 'Depok',
            'cibubur' => 'Cibubur',
        ][$this->lokasi] ?? 'Belum dipilih';
    }

    public function getDpStatusLabelAttribute(): string
    {
        return [
            'unpaid' => 'DP Belum Dibayar',
            'paid' => 'DP Sudah Dibayar',
            'lunas' => 'Lunas',
        ][$this->status_dp] ?? 'DP Belum Dibayar';
    }

    public function getTotalAmountFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    public function getReservationCodeAttribute()
    {
        return $this->kode_reservasi;
    }

    public function getCustomerNameAttribute()
    {
        return $this->nama_pelanggan;
    }

    public function getCustomerEmailAttribute()
    {
        return $this->email_pelanggan;
    }

    public function getCustomerPhoneAttribute()
    {
        return $this->telepon_pelanggan;
    }

    public function getGuestsAttribute()
    {
        return $this->jumlah_orang;
    }

    public function getReservationDateAttribute()
    {
        return $this->tanggal_reservasi;
    }

    public function getReservationTimeAttribute()
    {
        return $this->jam_reservasi;
    }

    public function getNotesAttribute()
    {
        return $this->catatan;
    }

    public function getTableNumberAttribute()
    {
        return $this->nomor_meja;
    }

    public function getOrderItemsAttribute()
    {
        return $this->item_pesanan;
    }

    public function getTotalAmountAttribute()
    {
        return $this->total_harga;
    }

    public function getDpAmountAttribute()
    {
        return $this->jumlah_dp;
    }

    public function getDpStatusAttribute()
    {
        return $this->status_dp;
    }

    public function getRemainingAmountAttribute()
    {
        return $this->sisa_pembayaran;
    }

    public function getCancellationChargeAttribute()
    {
        return $this->biaya_pembatalan;
    }

    public function getStatusAttribute()
    {
        return $this->status_reservasi;
    }
}
