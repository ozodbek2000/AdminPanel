<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Редактировать страницу
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('pages.update', $page) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Название</label>
                        <input type="text" name="name" value="{{ old('name', $page->name) }}" class="w-full border-gray-300 rounded">
                        @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Краткое описание</label>
                        <textarea name="short_description" rows="3" class="w-full border-gray-300 rounded">{{ old('short_description', $page->short_description) }}</textarea>
                        @error('short_description') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Полное описание (HTML)</label>
                        <textarea name="description" rows="6" class="w-full border-gray-300 rounded">{{ old('description', $page->description) }}</textarea>
                        @error('description') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Обновить
                    </button>
                    <a href="{{ route('pages.index') }}" class="ml-2 text-gray-600">Отмена</a>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
