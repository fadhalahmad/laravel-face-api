@extends('layouts.main')

@section('container')
<div class="content-wrapper">
    <section class="content-header">
      <h1>
        CRUD Permission
        <small>Control panel</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="admin-lte/#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Crud Standar</li>
      </ol>
    </section>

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
                  <a href="{{ route('user.add') }}" class="btn btn-success btn-sm">
                    <i class="fa fa-plus"></i> Add Data
                  </a>
                </div>
                <div class="box-body">
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>User Level</th>
                            <th>Image</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data_user as $item)
                        <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->email }}</td>
                        <td>
                            @if ($item->role == 1)
                                all access
                            @elseif ($item->role == 2)
                                read, update, delete
                            @else
                                create, read, update
                            @endif
                        </td>
                        <td><img src="{{ $item->u_img }}" alt="" width="100px"></td>
                        <td>
                            <a href="/user/edit/{{ $item->id }}" class="btn btn-sm btn-info">
                                <i class="fa fa-edit"></i>
                            </a>
                            <a href="/user/delete/{{ $item->id }}" class="btn btn-sm btn-danger" onclick="return confirm('Anda Yakin?')">
                                <i class="fa fa-trash"></i>
                            </a>
                            <!-- Tombol untuk membuka modal dengan data id -->
                            <a href="/user-face/{{ $item->id }}" class="btn btn-sm btn-warning">
                                <i class="fa fa-camera"></i> Add Face
                            </a>
                            </button>
                        </td>
                        </tr>
                        @endforeach
                    </tbody>
                  </table>
                </div>
            </div>
        </div>
      </div>
    </section>
</div>

@endsection
