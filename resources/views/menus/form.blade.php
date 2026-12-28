@extends('layout')
@section('content')
<h1>{{ $menu->exists ? 'Detail menu' : 'Tambah menu' }}</h1>
<form class="card" style="max-width:560px" method="post" enctype="multipart/form-data" action="{{ $menu->exists ? route('menu.update',$menu) : route('menu.store') }}">
@csrf @if($menu->exists) @method('put') @endif
<label>Nama menu<input name="name" value="{{ old('name',$menu->name) }}" required></label>
<label>Kategori<select name="category">@foreach(['Makanan','Minuman','Roti & Kue','Camilan'] as $c)<option @selected(old('category',$menu->category)===$c)>{{ $c }}</option>@endforeach</select></label>
<label>Deskripsi<textarea name="description">{{ old('description',$menu->description) }}</textarea></label>
<label>Harga normal (Rp)<input type="number" name="price" min="0" value="{{ old('price',$menu->price) }}" required></label>
<label>Diskon (%)<input type="number" name="discount" min="0" max="90" value="{{ old('discount',$menu->discount ?? 30) }}" required></label>
<label>Stok<input type="number" name="stock" min="0" value="{{ old('stock',$menu->stock) }}" required></label>
<label>Foto (maks. 2 MB)<input type="file" name="photo" accept="image/*"></label>
<button class="btn">Simpan menu</button></form>
@endsection