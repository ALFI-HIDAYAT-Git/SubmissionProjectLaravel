<!-- resources/views/join/jumlah.blade.php -->
@extends('layouts.app')
@section('judul', 'Jumlah Anggota')
@section('isi')
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jumlah Pinjam</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->nama }}</td>
                <td>{{ $row->jumlah_peminjaman }}</td>
            </tr>
        @endforeach
    </tbody>
@endsection