<!-- resources/views/join/relasi.blade.php -->
@extends('layouts.app')
@section('judul', 'Relasi: Anggota dan Buku yang Dipinjam')
@section('isi')
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->anggota->nama }}</td>
                    <td>{{ $row->buku->judul }}</td>
                    <td>{{ $row->tanggal_pinjam }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection