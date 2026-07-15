<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <a href="{{ route('pages.index') }}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-md transition">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Страницы</h3>
                    <p class="text-gray-500">Управление страницами сайта</p>
                </a>

                <a href="{{ route('categories.index') }}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-md transition">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Категории</h3>
                    <p class="text-gray-500">Управление категориями товаров</p>
                </a>

                <a href="{{ route('products.index') }}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-md transition">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Товары</h3>
                    <p class="text-gray-500">Управление товарами</p>
                </a>

            </div>
        </div>
    </div>
</x-app-layout>
