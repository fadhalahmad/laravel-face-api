@extends('layouts.main')

@section('container')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        CRUD Setting
        <small>Control panel</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Crud Standar</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <div class="row">
        <div class="col-md-6">
            <div class="box">
                <div class="box-header">

                    @if (Session::has('success'))
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h4><i class="icon fa fa-check"></i> Sukses</h4>
                        {{ Session::get('success') }}
                    </div>
                    @endif

                </div>
                <!-- /.box-header -->
                <div class="box-body">
                  <table id="example1" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($data_menu as $item)
                        <tr>
                            <td>{{ $item->menu1 }}</td>
                            <td>
                                <!-- Edit Button -->
                                <button class="btn btn-sm btn-info edit-button"
                                        data-id="{{ $item->id }}"
                                        data-menu="{{ $item->menu1 }}"
                                        data-toggle="modal"
                                        data-target="#editModal">
                                    <i class="fa fa-edit"></i>
                                </button>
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

      <!-- Modal Edit -->
      <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
              <div class="modal-content">
                  <form method="POST" action="{{ route('menu.update') }}">
                      @csrf
                      <div class="modal-header">
                          <h5 class="modal-title" id="editModalLabel">Edit Menu</h5>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                          </button>
                      </div>
                      <div class="modal-body">
                          <input type="hidden" name="id" id="edit-id">
                          <div class="form-group">
                              <label for="edit-menu1">Name</label>
                              <input type="text" class="form-control" id="edit-menu1" name="menu1" required>
                          </div>
                      </div>
                      <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          <button type="submit" class="btn btn-primary">Save changes</button>
                      </div>
                  </form>
              </div>
          </div>
      </div>

    </section>
    <!-- /.content -->
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
    $(document).on('click', '.edit-button', function() {
        var id = $(this).data('id');
        var menu = $(this).data('menu');

        // console.log('ID:', id, 'Menu:', menu);

        // Set data to modal inputs
        $('#edit-id').val(id);
        $('#edit-menu1').val(menu);
    });
});
</script>
@endsection



