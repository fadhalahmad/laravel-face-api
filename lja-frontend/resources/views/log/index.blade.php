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

                <a href="{{ route('export.xlsx') }}" class="btn btn-success btn-sm">
                    <i class="fa fa-download"></i> Download Excel
                </a>

                </div>
                <!-- /.box-header -->
                <div class="box-body">
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Activity</th>
                            <th>Browser Use</th>
                            <th>User</th>
                            <th>Time</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($data_log as $item)
                        <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->activity }}</td>
                        <td>{{ $item->log_browser }}</td>
                        <td>{{ $item->log_username }}</td>
                        <td>{{ $item->created_at }}</td>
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
