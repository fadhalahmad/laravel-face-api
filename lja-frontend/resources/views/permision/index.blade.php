@extends('layouts.main')

@section('container')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        CRUD Permision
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
        <div class="col-md-12">
            <div class="box">
                <div class="box-header">

                    @if (Session::has('success'))
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h4><i class="icon fa fa-check"></i> Sukses</h4>
                        {{ Session::get('success') }}
                    </div>
                    @endif
                  <a href="{{ route('permision.add') }}" class="btn btn-success btn-sm">
                    <i class="fa fa-plus"></i> Add Data
                  </a>

                </div>
                <!-- /.box-header -->
                <div class="box-body">
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Role Name</th>
                            <th>Permision</th>
                            <th>Role Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($data_role as $item)
                        <tr>
                        <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->role_name }}</td>
                            <td>
                                @if ($item->role_cod == 1)
                                    all access
                                @elseif ($item->role_cod == 2)
                                    read, update, delete
                                @else
                                    create, read, update
                                @endif
                            </td>
                            <td>{{ $item->role_description }}</td>
                            <td>
                                <a href="/permision/edit/{{ $item->id }}" class="btn btn-sm btn-info">
                                    <i class="fa fa-edit"></i>
                                </a>

                                <a href="/permision/delete/{{ $item->id }}" class="btn btn-sm btn-danger" onclick="return confirm('Anda Yakin?')">
                                    <i class="fa fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                  </table>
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
