{{-- isi PDF data obat, memakai layout exports.layout --}}
@extends('exports.layout')

@section('title', 'Data Obat')

@section('content')
<table>
    <thead>
        <tr>
            <th class="text-center" style="width: 6%">No</th>
            <th>Nama Obat</th>
            <th>Kemasan</th>
            <th class="text-right">Harga</th>
            <th class="text-right">Stok</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($obats as $obat)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td>{{ $obat->nama_obat }}</td>
            <td>{{ $obat->kemasan ?? '-' }}</td>
            <td class="text-right">Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
            <td class="text-right">{{ $obat->stok }}</td>
        </tr>
        @empty
        <tr><td colspan="5" class="kosong">Belum ada data obat.</td></tr>
        @endforelse
    </tbody>
</table>
<p class="footer">Total: {{ $obats->count() }} jenis obat, {{ $obats->sum('stok') }} unit stok</p>
@endsection
