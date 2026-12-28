<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model {
    protected $guarded = [];
    public function menu() { return $this->belongsTo(Menu::class); }
    public function steps() {
        return $this->method === 'antar' ? ['baru', 'diproses', 'diantar', 'selesai'] : ['baru', 'diproses', 'selesai'];
    }
    // Pesanan ambil hanya bisa selesai lewat verifikasi kode QR
    public function nextStatus() {
        if ($this->method === 'ambil' && $this->status !== 'baru') return null;
        $s = $this->steps();
        return $s[array_search($this->status, $s) + 1] ?? null;
    }
}