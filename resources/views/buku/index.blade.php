@extends('layouts.app')

@section('content')
    <table border="1" cellspacing="0" cellpading="5">
        <thead>
            <tr>
                <th>#</th>
                <th> judul buku</th>
                <th>kategori </th>
                <th>jumlah</th>
                <th>banyak halaman </th>
                <th><a href="#"> tambah data</a></th>
            </tr>
        </thead>
        <tbody>
            @foreach($buku as $data)
            <tr>
                <td>{{$loop->index+1 }}</td>
                <td>{{$$data->judul}}</td>
                <td>{{$data->kategori}}</td>
                <td>{{$data->penerbit}}</td>
                <td>{{$data->jumlah}}</td>
                <td>{{$data->banyak_halaman}}</td>
                <td>
                    <a href="#">edit</a>
                    <button type="submit" onclick="return confirm('hapus buku ini?')">hapus</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endsection