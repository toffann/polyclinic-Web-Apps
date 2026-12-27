{{-- isi PDF data pasien, memakai layout exports.layout --}}
@extends('exports.layout')

@section('title', 'Data Pasien')

@section('content')
<table>
    <thead>
        <tr>
            <th class="text-center" style="width: 4%">No</th>
            <th>No. RM</th>
            <th>Nama Pasien</th>
            <th>Email</th>
            <th>No. KTP</th>
            <th>No. HP</th>
            <th>Alamat</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($pasiens as $pasien)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td>{{ $pasien->no_rm ?? '-' }}</td>
            <td>{{ $pasien->nama }}</td>
            <td>{{ $pasien->email }}</td>
            <td>{{ $pasien->no_ktp }}</td>
            <td>{{ $pasien->no_hp }}</td>
            <td>{{ $pasien->alamat }}</td>
        </tr>
        @empty
        <tr><td colspan="7" class="kosong">Belum ada data pasien.</td></tr>
        @endforelse
    </tbody>
</table>
<p class="footer">Total: {{ $pasiens->count() }} pasien</p>
@endsection
