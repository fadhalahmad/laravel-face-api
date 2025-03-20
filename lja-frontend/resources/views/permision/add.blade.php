@extends('layouts.main')

@section('container')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
         Add
        <small>Data Role</small>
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
                  <form action="{{ route('permision.store') }}" method="post">
                    @csrf

                    <div class="form-group @error('role_name') has-error @enderror">
                        <label for="role_name" class="form-label">Role Name :</label>
                        <input type="text" name="role_name" class="form-control" id="role_name" autocomplete="off" value="{{ old('role_name') }}">

                        @error('role_name')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group @error('role_cod') has-error @enderror">
                        <label for="role_cod">Permission:</label>
                        <select name="role_cod" class="form-control" id="role_cod">
                            <option value="" disabled selected>Pilih Permission</option>
                            <option value="1" {{ old('role_cod') == 1 ? 'selected' : '' }}>All Acces</option>
                            <option value="2" {{ old('role_cod') == 2 ? 'selected' : '' }}>Create, Update, Delete(adm)</option>
                            <option value="3" {{ old('role_cod') == 3 ? 'selected' : '' }}>Create, Update, Delete(usr)</option>
                        </select>

                        @error('role_cod')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>


                    <div class="form-group @error('role_description') has-error @enderror">
                        <label for="role_description">Description :</label>
                        <input type="text" name="role_description" class="form-control" id="role_description" autocomplete="off" value="{{ old('role_description') }}">

                        @error('role_description')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <a href="{{ route('permision.index') }}" class="btn btn-sm btn-danger">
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
