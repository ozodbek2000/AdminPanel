<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Категории
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <a href="{{ route('categories.create') }}" class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    + Добавить категорию
                </a>

                <table class="w-full text-left border-collapse">
                    <thead>
                    <tr class="border-b">
                        <th class="py-2">Картинка</th>
                        <th class="py-2">Название</th>
                        <th class="py-2">Краткое описание</th>
                        <th class="py-2">Действия</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($categories as $category)
                        <tr class="border-b">
                            <td class="py-2">
                                @if ($category->image)
                                    <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" class="w-16 h-16 object-cover rounded">
                                @else
                                    —
                                @endif
                            </td>
                            <td class="py-2">{{ $category->name }}</td>
                            <td class="py-2">{{ Str::limit($category->short_description, 50) }}</td>
                            <td class="py-2 space-x-2">
                                <a href="{{ route('categories.edit', $category) }}" class="text-blue-600 hover:underline">Редактировать</a>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Удалить категорию?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $categories->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
