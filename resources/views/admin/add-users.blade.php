@include('admin.layout.header')
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title"> Add Users </h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
                  <li class="breadcrumb-item"><a href="/admin/users">Users</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Add Users</li>
                </ol>
              </nav>
            </div>
            <div class="row">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="text-success">{{session('success')}}</h4>
                    <h4 class="card-title">Add Vehicles</h4>
                    <form class="forms-sample" method="post" action="{{route('post-users')}}">
                      @csrf
                      <div class="form-group">
                        <label for="exampleInputName1">Name</label>
                        <input type="text" class="form-control" name="name" id="exampleInputName1" placeholder="Name">
                      </div>
                      @error('name')
                          <small class="text-danger">{{$message}}</small>
                      @enderror
                      <div class="form-group">
                        <label for="exampleInputEmail3">Email address</label>
                        <input type="text" class="form-control" name="email" id="exampleInputEmail3" placeholder="Email">
                      </div>
                      @error('email')
                          <small class="text-danger">{{$message}}</small>
                      @enderror
                      <div class="form-group">
                        <label for="exampleInputPassword4">Password</label>
                        <input type="password" class="form-control" name="password" id="exampleInputPassword4" placeholder="Password">
                      </div>
                      @error('password')
                          <small class="text-danger">{{$message}}</small>
                      @enderror
                      <div class="form-group">
                        <label for="exampleInputPhone">Phone</label>
                        <input type="text" class="form-control" name="phone" id="exampleInputPhone" placeholder="Password">
                      </div>
                      @error('phone')
                          <small class="text-danger">{{$message}}</small>
                      @enderror
                      <div class="form-group">
                        <label for="exampleInputPhone">Role</label><br/>
                        Admin <input type="radio" name="role" class="me-4" value="admin">
                        User <input type="radio" name="role" value="user"> 
                      </div>
                      @error('role')
                          <small class="text-danger">{{$message}}</small>
                      @enderror
                      <button type="submit" class="btn btn-primary me-2">Submit</button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- content-wrapper ends -->
        </div>
        <!-- main-panel ends -->
@include('admin.layout.footer')