@extends('layouts.public')

@section('title', 'Menu')

@section('content')
<div class="space-y-8 pb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Our Menu</h1>
        <p class="mt-1 text-gray-600">No account needed. Add items and checkout as a guest.</p>
    </div>

    @forelse($categories as $category)
        <section class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            <h2 class="bg-gray-50 px-4 py-4 text-lg font-semibold text-gray-900 border-b border-gray-200 sm:px-6">
                {{ $category->name }}
            </h2>
            @if($category->description)
                <p class="px-4 py-2 text-sm text-gray-600 sm:px-6">{{ $category->description }}</p>
            @endif
            <ul class="divide-y divide-gray-100">
                @forelse($category->menuItems as $item)
                    <li class="flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:gap-6 sm:p-5 hover:bg-gray-50/50">
                        @if($item->image)
                            <img src="{{ media_url($item->image) }}?v={{ $item->updated_at->timestamp }}" alt="{{ $item->name }}" class="h-28 w-28 rounded-xl object-cover shrink-0 sm:h-24 sm:w-24" onerror="this.onerror=null;this.src='{{ menu_image_placeholder() }}';">
                        @else
                            <div class="h-28 w-28 rounded-xl bg-gray-200 flex items-center justify-center shrink-0 sm:h-24 sm:w-24">
                                <svg class="h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14" />
                                </svg>
                            </div>
                        @endif
                        <div class="min-w-0 flex-1">
                            <h3 class="text-base font-semibold text-gray-900 sm:text-lg">{{ $item->name }}</h3>
                            @if($item->description)
                                <p class="mt-1 text-sm text-gray-600 line-clamp-2">{{ $item->description }}</p>
                            @endif
                            <p class="mt-2 text-base font-semibold text-indigo-600">${{ number_format($item->price, 2) }}</p>
                        </div>
                        <div class="shrink-0">
                            <form action="{{ route('cart.add', $item->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-base font-medium text-white hover:bg-indigo-500 touch-manipulation min-h-[44px]">
                                    Add to cart
                                </button>
                            </form>
                        </div>
                    </li>
                @empty
                    <li class="px-4 py-8 text-center text-sm text-gray-500 sm:px-6">No items in this category.</li>
                @endforelse
            </ul>
        </section>
    @empty
        <div class="rounded-2xl border border-gray-200 bg-white p-10 text-center shadow-sm">
            <p class="text-gray-600">No menu categories available yet.</p>
        </div>
    @endforelse
</div>
@endsection
