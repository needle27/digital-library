@extends('member.layout')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Riwayat Peminjaman</h1>
    <table class="w-full border">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-2 border">Buku</th>
                <th class="p-2 border">Tanggal Pinjam</th>
                <th class="p-2 border">Tanggal Kembali</th>
                <th class="p-2 border">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($borrows as $borrow)
                <tr>
                    <td class="p-2 border">{{ $borrow->book->title }}</td>
                    <td class="p-2 border">{{ $borrow->borrow_date }}</td>
                    <td class="p-2 border">{{ $borrow->return_date }}</td>
                    <td class="p-2 border">
                        @if($borrow->status == 'borrowed')
                            <span class="text-yellow-500">Dipinjam</span>
                        @elseif($borrow->status == 'returned')
                            <span class="text-green-500">Dikembalikan</span>
                        @else
                            <span class="text-red-500">Terlambat</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection