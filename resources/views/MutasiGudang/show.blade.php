@extends('dashboard')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-6">
                Detail Mutasi: {{ $mutation->request_number }}
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 text-sm">
                <div><strong>Dari Gudang:</strong> {{ $mutation->sourceWarehouse->name }}</div>
                <div><strong>Ke Gudang:</strong> {{ $mutation->destinationWarehouse->name }}</div>
                <div><strong>Tanggal Permintaan:</strong> {{ \Carbon\Carbon::parse($mutation->request_date)->format('d M Y') }}</div>
                <div><strong>Status:</strong> <span class="font-bold">{{ $mutation->status }}</span></div>
            </div>

            <h3 class="text-lg font-semibold mb-4">Detail Barang</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left">Item</th>
                            <th class="px-6 py-3 text-center">Qty Diminta</th>
                            <th class="px-6 py-3 text-center">Qty Dikirim</th>
                            <th class="px-6 py-3 text-center">Qty Diterima</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($mutation->details as $detail)
                        <tr>
                            <td class="px-6 py-4">{{ $detail->item->name }} ({{$detail->item->sku}})</td>
                            <td class="px-6 py-4 text-center">{{ $detail->quantity_requested }}</td>
                            <td class="px-6 py-4 text-center">{{ $detail->quantity_shipped }}</td>
                            <td class="px-6 py-4 text-center">{{ $detail->quantity_received }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-8 flex justify-between items-center">
                <a href="{{ route('mutasigudang.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                    &larr; Kembali ke Daftar
                </a>
                
                <div class="flex items-center space-x-3">
                    @php $user = auth()->user(); @endphp

                    @if ($mutation->status == 'PENDING' && $mutation->source_warehouse_id == $user->warehouse_id)
                        <form action="{{ route('mutasigudang.ship', $mutation) }}" method="POST" onsubmit="return confirm('Anda yakin ingin mengirim barang ini? Stok akan langsung dikurangi.');">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500">Kirim Barang</button>
                        </form>
                    @endif

                    @if ($mutation->status == 'SHIPPED' && $mutation->destination_warehouse_id == $user->warehouse_id)
                        <form action="{{ route('mutasigudang.receive', $mutation) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menerima barang ini? Stok akan langsung ditambahkan.');">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500">Terima Barang</button>
                        </form>
                    @endif

                    @if ($mutation->status == 'PENDING' && $mutation->requester_id == $user->id)
                        <form action="{{ route('mutasigudang.cancel', $mutation) }}" method="POST" onsubmit="return confirm('Anda yakin ingin membatalkan permintaan ini?');">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500">Batalkan Permintaan</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection