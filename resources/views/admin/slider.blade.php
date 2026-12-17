@include('admin.layout.header')        
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title"> Slider </h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Slider</li>
                </ol>
              </nav>
            </div>
            <div class="row">
              <div class="col-lg-12 stretch-card">
                <div class="card">
                  <div class="card-body">
                    <a href="{{route('add-slider')}}" class="btn btn-primary mb-3">Add Slider</a>
                    <div class="table-responsive">
                      <h4 class="text-success">{{session('success')}}</h4>
                      <table class="table table-bordered">
                        <thead>
                          <tr>
                            <th> #Id </th>
                            <th> Heading </th>
                            <th> Description </th>
                            <th> Image </th>
                            <th> Created At </th>
                            <th> Action </th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach ($slider as $item)   
                            <tr class="table-info">
                              <td>{{$item->id}}</td>
                              <td>{{$item->heading}}</td>
                              <td>{{$item->desc}}</td>
                              <td><img src="{{url('storage/'.$item->image)}}"/></td>
                              <td>{{$item->created_at}}</td>
                              <td>
                                <a href="{{route('delete-slider',['id'=>$item->id])}}">
                                  <span class="icon-trash text-danger"></span>
                                </a>
                              </td>
                            </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                    {{ $slider->links() }}
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- content-wrapper ends -->
        </div>
        <!-- main-panel ends -->
@include('admin.layout.footer') 