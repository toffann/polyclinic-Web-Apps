{{-- isi PDF data dokter, memakai layout exports.layout --}}
@extends('exports.layout')

@section('title', 'Data Dokter')

@section('content')
<table>
    <thead>
        <tr>
            <th class="text-center" style="width: 4%">No</th>
            <th>Nama Dokter</th>
            <th>Email</th>
            <th>No. KTP</th>
            <th>No. HP</th>
            <th>Alamat</th>
            <th>Poli</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($dokters as $dokter)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td>{{ $dokter->nama }}</td>
            <td>{{ $dokter->email }}</td>
            <td>{{ $dokter->no_ktp }}</td>
            <td>{{ $dokter->no_hp }}</td>
            <td>{{ $dokter->alamat }}</td>
            <td>{{ $dokter->poli->nama_poli ?? '-' }}</td>
        </tr>
        @empty
        <tr><td colspan="7" class="kosong">Belum ada data dokter.</td></tr>
        @endforelse
    </tbody>
</table>
<p class="footer">Total: {{ $dokters->count() }} dokter</p>
@endsection
