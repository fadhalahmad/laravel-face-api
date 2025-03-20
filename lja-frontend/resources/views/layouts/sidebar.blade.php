<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel">
        <div class="pull-left image">
            {{-- get dari u_img --}}
          <img src="/admin-lte/dist/img/user2-160x160.jpg" class="img-circle" alt="User Image">
        </div>
        <div class="pull-left info">
          <p>{{ Session::get('name') }}</p>
          <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
        </div>
      </div>
      <!-- search form -->
      {{-- <form action="#" method="get" class="sidebar-form">
        <div class="input-group">
          <input type="text" name="q" class="form-control" placeholder="Search...">
          <span class="input-group-btn">
                <button type="submit" name="search" id="search-btn" class="btn btn-flat"><i class="fa fa-search"></i>
                </button>
              </span>
        </div>
      </form> --}}
      <!-- /.search form -->
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu" data-widget="tree">
        <li class="header">MAIN NAVIGATION</li>
        {{-- {{ dd($data); }} --}}

        <li class="{{ Request::is('home*') ? 'active' : NULL }}">
          <a href="{{ route('home.index') }}">
            <i class="fa fa-dashboard"></i> <span>{{ $data[0]->menu1 }}</span>
          </a>
        </li>

        {{-- <li class="treeview {{ Request::is('crud_standar*') || Request::is('crud_upload') ? 'active' : NULL }}">
          <a href="/admin-lte/#">
            <i class="fa fa-pie-chart"></i>
            <span>CRUD</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class="{{ Request::is('crud_standar*') ? 'active' : NULL }}">
              <a href="{{ route('crud_standar.index') }}"><i class="fa fa-circle-o"></i> CRUD Standar</a>
            </li>

            <li class="{{ Request::is('crud_upload*') ? 'active' : NULL }}">
              <a href="{{ route('crud_upload.index') }}"><i class="fa fa-circle-o"></i> CRUD Upload</a>
            </li>
          </ul>
        </li> --}}

        <li class="treeview {{ Request::is('permision*') || Request::is('crud_upload') ? 'active' : NULL }}">
            <a href="/admin-lte/#">
              <i class="fa fa-pie-chart"></i>
              <span>{{ $data[1]->menu1 }}</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>

            <ul class="treeview-menu">
                <li class="{{ Request::is('permision*') ? 'active' : NULL }}">
                <a href="{{ route('permision.index') }}"><i class="fa fa-circle-o"></i>{{ $data[2]->menu1 }}</a>
                </li>

                <li class="{{ Request::is('user*') ? 'active' : NULL }}">
                <a href="{{ route('user.index') }}"><i class="fa fa-circle-o"></i> {{ $data[3]->menu1 }}</a>
                </li>

                <li class="{{ Request::is('menu*') ? 'active' : NULL }}">
                    <a href="{{ route('menu.index') }}"><i class="fa fa-circle-o"></i> {{ $data[4]->menu1 }}</a>
                </li>
            </ul>
        </li>

        <li class="header">USER</li>

        <li><a href="{{ route('logout') }}"><i class="fa fa-times text-red"></i> <span>LOGOUT</span></a></li>
      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>
