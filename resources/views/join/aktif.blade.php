<!-- resources/views/join/aktif.blade.php -->
@extends('layouts.app')
@section('judul', 'Anggota Aktif')
@section('isi')
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->nama }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection