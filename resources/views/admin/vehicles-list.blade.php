@include('admin.layout.header')        
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title"> Vehicles List </h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Vehicles List</li>
                </ol>
              </nav>
            </div>
            <div class="row">
              <div class="col-lg-12 stretch-card">
                <div class="card">
                  <h4 class="text-success">{{session('success')}}</h4>
                  <div class="card-body">
                    <a href="{{route('add-vehicles')}}" class="btn btn-primary mb-3">Add Vehicles</a>
                    <div class="table-responsive">
                      <table class="table table-bordered">
                        <thead>
                          <tr>
                            <th> #Id </th>
                            <th> Vehicle Name </th>
                            <th> Brand </th>
                            <th> Model </th>
                            <th> Year </th>
                            <th> Images </th>
                            <th> Origin </th>
                            <th> Condition </th>
                            <th> Odometer </th>
                            <th> Mileage </th>
                            <th> Color </th>
                            <th> Fuel Type </th>
                            <th> Vehicle No. </th>
                            <th> Owener Id </th>
                            <th> Created At </th>
                            <th> Action </th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach ($vehicle as $item)
                          @php
                            $image = json_decode($item->images);  
                          @endphp
                          <tr class="table-info">
                            <td> {{$item->id}} </td>
                            <td> {{$item->vehicle_name}} </td>
                            <td> {{$item->brand}} </td>
                            <td> {{$item->model}} </td>
                            <td> {{$item->year}} </td>
                            <td> 
                              @foreach ($image as $img)
                                <img src="{{url('storage/'.$img)}}" alt=""> 
                              @endforeach
                            </td>
                            <td> {{$item->origin}} </td>
                            <td> {{$item->condition}} </td>
                            <td> {{$item->odometer}} </td>
                            <td> {{$item->mileage}} </td>
                            <td> {{$item->color}} </td>
                            <td> {{$item->fuel_type}} </td>
                            <td> {{$item->vehicle_no}} </td>
                            <td> {{$item->owner_id}} </td>
                            <td> {{$item->created_at}} </td>
                            <td>
                               <a href="{{route('update-vehicles',['id'=>$item->id])}}">
                                <i class="icon-pencil text-success"></i>
                              </a>
                              {{-- <a href="{{route('delete-vehicles',['id'=>$item->id])}}">
                                <span class="icon-trash text-danger"></span>
                              </a> --}}
                            </td>
                          </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                    {{$vehicle->links()}}
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- content-wrapper ends -->
        </div>
        <!-- main-panel ends -->
@include('admin.layout.footer') 