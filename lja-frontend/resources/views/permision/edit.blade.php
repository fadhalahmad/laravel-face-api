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
                  <form action="{{ route('permision.update') }}" method="post">
                    @csrf

                    <input type="text" name="id" value="{{ $data_permision->id }}" hidden>

                    <div class="form-group @error('role_name') has-error @enderror">
                        <label for="role_name">Role Name :</label>
                        <input type="text" name="role_name" class="form-control" id="role_name" autocomplete="off" value="{{ old('role_name', $data_permision->role_name) }}">

                        @error('role_name')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group @error('role_cod') has-error @enderror">
                        <label for="role_cod"> Permision :</label>
                        <select name="role_cod" class="form-control" id="role_cod">
                            <option value="" disabled selected>Pilih Permission</option>
                            <option value="1" {{ old('role_cod') == 1 || $data_permision->role_cod == 1 ? 'selected' : '' }}>All Acces</option>
                            <option value="2" {{ old('role_cod') == 2 || $data_permision->role_cod == 2 ? 'selected' : '' }}>Create, Update, Delete(adm)</option>
                            <option value="3" {{ old('role_cod') == 3 || $data_permision->role_cod == 3 ? 'selected' : '' }}>Create, Update, Delete(usr)</option>
                        </select>
                        @error('role_cod')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group @error('role_description') has-error @enderror">
                        <label for="role_description">Role Description :</label>
                        <textarea name="role_description" id="role_description" class="form-control">{{ old('role_description', $data_permision->role_description) }}</textarea>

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
