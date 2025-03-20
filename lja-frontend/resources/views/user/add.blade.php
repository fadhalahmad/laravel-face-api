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
                  <form action="{{ route('user.store') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group @error('name') has-error @enderror">
                        <label for="name">Name :</label>
                        <input type="text" name="name" class="form-control" autocomplete="off" value="{{ old('name') }}">

                        @error('name')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group @error('email') has-error @enderror">
                        <label for="email">Email :</label>
                        <input type="text" name="email" class="form-control" id="email" autocomplete="off" value="{{ old('email') }}">

                        @error('email')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group @error('password') has-error @enderror">
                        <label for="password">password :</label>
                        <input type="password" name="password" class="form-control" id="password" autocomplete="off" value="{{ old('password') }}">

                        @error('password')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group @error('role') has-error @enderror">
                        <label for="role">Role :</label>
                        <select name="role" id="role" class="form-control">
                            @foreach ($data_role as $item)
                            <option  value="{{ $item->role_cod }}">{{ $item->role_name }}</option>
                            @endforeach
                        </select>
                        {{-- <input type="text" name="role" class="form-control" id="role" autocomplete="off" value="{{ old('role') }}"> --}}

                        @error('role')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>


                    <div class="form-group @error('u_img') has-error @enderror">
                        <label for="u_img">Image :</label>
                        <input type="file" name="u_img" class="form-control" id="u_img" autocomplete="off" value="{{ old('u_img') }}">

                        @error('u_img')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <a href="{{ route('user.index') }}" class="btn btn-sm btn-danger">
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
