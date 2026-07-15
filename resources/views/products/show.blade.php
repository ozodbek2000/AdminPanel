<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if ($product->image)
                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-48 h-48 object-cover rounded mb-4">
                @endif

                <p class="text-sm text-gray-500 mb-2">Категория: {{ $product->category->name }}</p>
                <p class="text-gray-600 mb-4">{{ $product->short_description }}</p>

                <div class="prose max-w-none">
                    {!! $product->description !!}
                </div>

                <a href="{{ route('products.index') }}" class="inline-block mt-6 text-blue-600 hover:underline">← Назад к списку</a>
            </div>
        </div>
    </div>
</x-app-layout>
