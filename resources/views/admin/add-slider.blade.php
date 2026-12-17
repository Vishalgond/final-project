@include('admin.layout.header')
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title"> Add Slider </h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
                  <li class="breadcrumb-item"><a href="{{route('get-slider')}}">Slider</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Add Slider</li>
                </ol>
              </nav>
            </div>
            <div class="row">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="text-success">{{session('success')}}</h4>
                    <h4 class="card-title">Add Slider</h4>
                    <form class="forms-sample" method="post" action="{{route('post-slider')}}" enctype="multipart/form-data">
                      @csrf
                      <div class="form-group">
                        <label for="exampleInputName1">Heading</label>
                        <input type="text" class="form-control" name="heading" id="exampleInputName1" placeholder="Heading">
                      </div>
                      @error('heading')
                          <small class="text-danger">{{$message}}</small>
                      @enderror
                      <div class="form-group">
                        <label for="exampleInputEmail3">Description</label>
                        <input type="text" class="form-control" name="desc" id="exampleInputEmail3" placeholder="Email">
                      </div>
                      @error('desc')
                          <small class="text-danger">{{$message}}</small>
                      @enderror
                      <div class="form-group">
                        <label for="exampleInputPassword4">Image</label>
                        <input type="file" class="form-control" name="image" id="exampleInputPassword4" placeholder="Password">
                      </div>
                      @error('image')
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