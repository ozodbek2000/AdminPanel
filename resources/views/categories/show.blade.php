<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $category->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if ($category->image)
                    <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" class="w-48 h-48 object-cover rounded mb-4">
                @endif

                <p class="text-gray-600 mb-4">{{ $category->short_description }}</p>

                <div class="prose max-w-none">
                    {!! $category->description !!}
                </div>

                <a href="{{ route('categories.index') }}" class="inline-block mt-6 text-blue-600 hover:underline">← Назад к списку</a>
            </div>
        </div>
    </div>
</x-app-layout>
