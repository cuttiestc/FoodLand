@extends('layouts.app')

@section('title', 'Ulasan Customer - foodLand')
@section('header_title', 'Ulasan dari Customer')

@section('content')
<div class="space-y-4 max-w-3xl">
    @forelse($reviews as $review)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex justify-between items-center mb-2">
                <div>
                    <p class="font-bold text-gray-900 text-sm">{{ $review->customer_name }}</p>
                    <p class="text-xs text-[#2E7D32]">{{ $review->menu->name ?? 'Menu' }}</p>
                </div>
                <div class="text-amber-500 text-sm">
                    {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                </div>
            </div>
            <p class="text-sm text-gray-600">{{ $review->comment }}</p>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center text-sm text-gray-500">
            Belum ada ulasan dari customer.
        </div>
    @endforelse
</div>
@endsection