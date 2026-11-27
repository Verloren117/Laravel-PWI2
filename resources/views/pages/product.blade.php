@extends('layouts.master')

@section('content')
    <h2>Daftar produk kami</h2>
    <hr>

    <a href="#" class="btn btn-primary btn-sm mb-3">Tambah Data</a>

    <div class="card">
        <div class="card-header">Produk Kami</div>
        <div class="card-body">
            <table class="table table-bordered table-striped table-sm">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($produk as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $p['nama'] }}</td>
                            <td>{{ $p['stok'] }}</td>
                            <td>Rp. {{ number_format($p['harga'], 0, ',', '.') }}</td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm">Delete</button>
                                <button type="button" class="btn btn-warning btn-sm">Edit</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection