<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-bold mb-4">Selamat datang, {{ Auth::user()->name }}</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('products.index') }}" class="p-4 border rounded hover:bg-gray-50">Kelola Produk</a>
                    @endif

                    @if(in_array(Auth::user()->role, ['cashier','admin']))
                        <a href="{{ route('stock.in.index') }}" class="p-4 border rounded hover:bg-gray-50">Barang Masuk</a>
                        <a href="{{ route('stock.out.index') }}" class="p-4 border rounded hover:bg-gray-50">Barang Keluar</a>
                        <a href="{{ route('reports.index') }}" class="p-4 border rounded hover:bg-gray-50">Laporan</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
