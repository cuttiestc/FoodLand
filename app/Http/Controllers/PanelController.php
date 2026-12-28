<?php
namespace App\Http\Controllers;
use App\Models\{Menu, Order, Review, User, Mitra};
use Illuminate\Http\Request;

class PanelController extends Controller {
    public function dashboard() {
        return view('dashboard', [
            'stats' => [
                'Porsi tersisa' => Menu::sum('stock'),
                'Pesanan aktif' => Order::where('status', '!=', 'selesai')->count(),
                'Pendapatan' => 'Rp'.number_format(Order::where('status', 'selesai')->sum('total'), 0, ',', '.'),
                'Rating' => number_format(Review::avg('rating') ?? 0, 1),
            ],
            'mitra' => Mitra::first(),
            'menus' => Menu::where('stock', '>', 0)->orderByDesc('stock')->take(5)->get(),
        ]);
    }
    public function orders() { return view('orders', ['orders' => Order::with('menu')->latest()->get()]); }
    public function delivery() {
        return view('delivery', ['orders' => Order::with('menu')->where('method', 'antar')->latest()->get()]);
    }
    public function advance(Request $r, Order $order) {
        $next = $order->nextStatus();
        abort_unless($next, 422);
        if ($next === 'diantar') $order->courier = $r->validate(['courier' => 'required|max:60'])['courier'];
        $order->status = $next;
        $order->save();
        return back()->with('ok', "Pesanan $order->code: $next.");
    }
    public function verify(Request $r) {
        $code = $r->validate(['code' => 'required'])['code'];
        $o = Order::where(['code' => strtoupper(trim($code)), 'method' => 'ambil', 'status' => 'diproses'])->first();
        if (!$o) return back()->withErrors('Kode tidak ditemukan atau pesanan belum siap diambil.');
        $o->update(['status' => 'selesai']);
        return back()->with('ok', "Pesanan $o->code sudah diambil.");
    }
    public function users() { return view('users', ['users' => User::all()]); }
    public function addUser(Request $r) {
        User::create($r->validate(['name' => 'required', 'email' => 'required|email|unique:users', 'password' => 'required|min:8']));
        return back()->with('ok', 'User ditambahkan.');
    }
    public function deleteUser(User $user) {
        if ($user->is(auth()->user())) return back()->withErrors('Akun sendiri tidak bisa dihapus.');
        $user->delete();
        return back()->with('ok', 'User dihapus.');
    }
    public function reviews() { return view('reviews', ['reviews' => Review::latest()->get()]); }
    public function reply(Request $r, Review $review) {
        $review->update($r->validate(['reply' => 'required|max:300']));
        return back()->with('ok', 'Balasan disimpan.');
    }
    public function profile() { return view('profile', ['mitra' => Mitra::firstOrNew()]); }
    public function saveProfile(Request $r) {
        Mitra::firstOrNew()->fill($r->validate(['name' => 'required', 'address' => 'required', 'phone' => 'required', 'close_time' => 'required|date_format:H:i']))->save();
        return back()->with('ok', 'Profil disimpan.');
    }
}