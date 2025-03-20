@extends('layouts.main')

@section('container')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        CRUD Standar (Edit Data)
        <small>Control panel</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="admin-lte/#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Crud Standar</li>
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
                  <form action="{{ route('crud_standar.update') }}" method="post">
                    @csrf

                    <input type="text" name="id" value="{{ $data_employee->id }}" hidden>

                    <div class="form-group @error('nip') has-error @enderror">
                        <label for="nip">NIP :</label>
                        <input type="text" name="nip" class="form-control" autocomplete="off" value="{{ old('nip', $data_employee->nip) }}">

                        @error('nip')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group @error('nama_lengkap') has-error @enderror">
                        <label for="nama_lengkap">Nama Lengkap :</label>
                        <input type="text" name="nama_lengkap" class="form-control" id="nama_lengkap" autocomplete="off" value="{{ old('nama_lengkap', $data_employee->nama_lengkap) }}">

                        @error('nama_lengkap')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group @error('nomor_hp') has-error @enderror">
                        <label for="nomor_hp">Nomor HP :</label>
                        <input type="number" name="nomor_hp" class="form-control" id="nomor_hp" autocomplete="off" value="{{ old('nomor_hp', $data_employee->nomor_hp) }}">

                        @error('nomor_hp')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group @error('alamat') has-error @enderror">
                        <label for="alamat">Alamat :</label>
                        <textarea name="alamat" id="alamat" class="form-control">{{ old('alamat', $data_employee->alamat) }}</textarea>

                        @error('alamat')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <a href="{{ route('crud_standar.index') }}" class="btn btn-sm btn-danger">
                        <i class="fa fa-backward"></i> Back
                    </a>

                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="fa fa-save"></i> Update Data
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