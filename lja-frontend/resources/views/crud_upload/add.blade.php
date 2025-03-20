@extends('layouts.main')

@section('container')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        CRUD Upload (Add Data)
        <small>Control panel</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="admin-lte/#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Crud Upload</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <div class="row">
        <div class="col-md-6">
            <div class="box">
                <div class="box-header">

                </div>
                <!-- /.box-header -->
                <div class="box-body">
                  <form action="{{ route('crud_upload.store') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group @error('kode_barang') has-error @enderror">
                        <label for="kode_barang">Kode Barang :</label>
                        <input type="text" name="kode_barang" class="form-control" autocomplete="off" value="{{ old('kode_barang') }}">

                        @error('kode_barang')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group @error('nama_barang') has-error @enderror">
                        <label for="nama_barang">Nama Barang :</label>
                        <input type="text" name="nama_barang" class="form-control" id="nama_barang" autocomplete="off" value="{{ old('nama_barang') }}">

                        @error('nama_barang')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group @error('gambar') has-error @enderror">
                        <label for="gambar">Gambar :</label>
                        <input type="file" name="gambar" class="form-control" id="gambar" autocomplete="off" value="{{ old('gambar') }}">

                        @error('gambar')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <a href="{{ route('crud_upload.index') }}" class="btn btn-sm btn-danger">
                        <i class="fa fa-backward"></i> Back
                    </a>

                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="fa fa-save"></i> Simpan Data
                    </button>

                  </form>
                </div>
                <!-- /.box-body -->
            </div>
            <!-- /.box -->
        </div>
      </div>

    </section>
    <!-- /.content -->
</div>
@endsection