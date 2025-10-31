@extends('dashboard')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-4 flex space-x-4">
            <a href="{{ route('mutasigudang.create') }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 active:bg-green-900 focus:outline-none focus:border-green-900 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150">
                Buat Permintaan Baru
            </a>
            
            <a href="{{ route('stocks.overview') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                Laporan Stok
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left">No. Request</th>
                            <th class="px-6 py-3 text-left">Asal</th>
                            <th class="px-6 py-3 text-left">Tujuan</th>
                            <th class="px-6 py-3 text-left">Status</th>
                            <th class="px-6 py-3 text-left">Tanggal</th>
                            <th class="px-6 py-3 text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($mutations as $mutation)
                            <tr>
                                <td class="px-6 py-4">{{ $mutation->request_number }}</td>
                                <td class="px-6 py-4">{{ $mutation->sourceWarehouse->name }}</td>
                                <td class="px-6 py-4">{{ $mutation->destinationWarehouse->name }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        @if($mutation->status == 'PENDING') bg-yellow-100 text-yellow-800 @endif
                                        @if($mutation->status == 'SHIPPED') bg-blue-100 text-blue-800 @endif
                                        @if($mutation->status == 'RECEIVED') bg-green-100 text-green-800 @endif
                                    ">
                                        {{ $mutation->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">{{ \Carbon\Carbon::parse($mutation->request_date)->format('d M Y') }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('mutasigudang.show', $mutation) }}" class="text-indigo-600 hover:text-indigo-900">Lihat Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center">Tidak ada data mutasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection