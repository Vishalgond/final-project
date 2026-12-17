@include('admin.layout.header')        
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title"> Users List </h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Users List</li>
                </ol>
              </nav>
            </div>
            <div class="row">
              <div class="col-lg-12 stretch-card">
                <div class="card">
                  <div class="card-body">
                    <a href="/admin/add-users" class="btn btn-primary mb-3">Add Users</a>
                    <div class="table-responsive">
                      <h4 class="text-success">{{session('success')}}</h4>
                      <table class="table table-bordered">
                        <thead>
                          <tr>
                            <th> #Id </th>
                            <th> Name </th>
                            <th> Email </th>
                            <th> Phone </th>
                            <th> Role </th>
                            <th> Created At </th>
                            <th> Action </th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach ($user as $item)   
                            <tr class="table-info">
                              <td>{{$item->id}}</td>
                              <td>{{$item->name}}</td>
                              <td>{{$item->email}}</td>
                              <td>{{$item->phone}}</td>
                              <td>{{ucFirst($item->role)}}</td>
                              <td>{{$item->created_at}}</td>
                              <td>
                                <a href="{{route('update-users',['id'=>$item->id])}}" class="pe-3">
                                  <i class="icon-pencil text-success"></i>
                                </a>
                                <a href="{{route('delete-users',['id'=>$item->id])}}">
                                  <span class="icon-trash text-danger"></span>
                                </a>
                              </td>
                            </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                    {{ $user->links() }}
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- content-wrapper ends -->
        </div>
        <!-- main-panel ends -->
@include('admin.layout.footer') 