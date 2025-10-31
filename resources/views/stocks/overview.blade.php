@extends('dashboard')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-6">
            Laporan Stok Gudang
        </h2>

        <div class="mb-8">
            <h3 class="text-lg font-bold text-gray-700 mb-4">Ringkasan Stok Keseluruhan</h3>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left">Item</th>
                                <th class="px-6 py-3 text-center">Stok Tersedia</th>
                                <th class="px-6 py-3 text-center">Dalam Perjalanan</th>
                                <th class="px-6 py-3 text-center">Total Stok</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($items as $item)
                                @php
                                    $total = $totalStocks->get($item->id, 0);
                                    $inTransit = $inTransitStocks->get($item->id, 0);
                                    $available = $total - $inTransit;
                                @endphp
                                <tr>
                                    <td class="px-6 py-4">{{ $item->name }} ({{ $item->sku }})</td>
                                    <td class="px-6 py-4 text-center font-semibold">{{ $available }}</td>
                                    <td class="px-6 py-4 text-center text-blue-600">{{ $inTransit }}</td>
                                    <td class="px-6 py-4 text-center font-bold">{{ $total }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <hr class="my-10">

        <h3 class="text-lg font-bold text-gray-700 mb-4">Rincian Stok per Gudang</h3>
        @foreach ($warehouses as $warehouse)
            <div class="mb-8">
                <h4 class="text-md font-semibold text-gray-600 mb-2">{{ $warehouse->name }}</h4>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                     <div class="p-0">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left">Nama Item</th>
                                    <th class="px-6 py-3 text-right">Jumlah Stok</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($warehouse->stocks->sortBy('item.name') as $stock)
                                    @if($stock->quantity > 0)
                                        <tr>
                                            <td class="px-6 py-4">{{ $stock->item->name }} ({{ $stock->item->sku }})</td>
                                            <td class="px-6 py-4 text-right font-semibold">{{ $stock->quantity }}</td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="2" class="px-6 py-4 text-center text-sm text-gray-500">
                                            Tidak ada stok di gudang ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach

         <div class="mt-6">
            <a href="{{ route('mutasigudang.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">
                &larr; Kembali ke Mutasi Gudang
            </a>
        </div>
    </div>
</div>
@endsection