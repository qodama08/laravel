@extends('layouts.master')

@section('konten')
      <h1>Halaman Produk</h1>
      <hr>
      <a href="/product/tambah" type="button" class="btn btn-primary mb-4">Tambah Data</a>
      <div class="alert alert-primary">
        <b>Nama Toko:</b> {{ $nama_toko }}
        <br>
        <b>Alamat:</b> {{ $alamat }}
        <br>
        <b>Type:</b> {{ $type }}
      </div>
      <div class="card">
            <div class="card-header">
                  Daftar Produk
            </div>
  <div class="card-body">
      <table class="table table-striped table-bordered">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Nama Produk</th>
      <th scope="col">Stok</th>
      <th scope="col">Harga</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">1</th>
      <td>Laptop Asus</td>
      <td>50</td>
      <td>10000000</td>
      <td>
          <button type="button" class="btn btn-warning btn-sm">Edit</button>
          <button type="button" class="btn btn-danger btn-sm">Hapus</button>
      </td>
    </tr>
    <tr>
      <th scope="row">2</th>
      <td>Laptop ROG</td>
      <td>60</td>
      <td>20000000</td>
      <td>
          <button type="button" class="btn btn-warning btn-sm">Edit</button>
          <button type="button" class="btn btn-danger btn-sm">Hapus</button>
      </td>
    </tr>
    <tr>
      <th scope="row">3</th>
      <td>Laptop Lenovo</td>
      <td>80</td>
      <td>15000000</td>
      <td>
          <button type="button" class="btn btn-warning btn-sm">Edit</button>
          <button type="button" class="btn btn-danger btn-sm">Hapus</button>
      </td>
    </tr>
  </tbody>
</table>
  </div>
</div>
@endsection