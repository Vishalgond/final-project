@include('admin.layout.header')
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title"> Vehicles </h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
                  <li class="breadcrumb-item"><a href="/admin/vehicles-list">Vehicles-List</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Update Vehicles</li>
                </ol>
              </nav>
            </div>
            <div class="row">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="text-success">{{session('success')}}</h4>
                    <h4 class="card-title">Update Vehicles</h4>
                    <form class="forms-sample" action="{{route('update-vehicles')}}" method="post" enctype="multipart/form-data">
                      <div class="form-group">
                        @csrf
                        <input type="hidden" name="id" value="{{$vehicle->id}}">
                        <label for="exampleInputName1">Vehicle Name</label>
                        <input type="text" value="{{$vehicle->vehicle_name}}" name="vehicle_name" class="form-control" id="exampleInputName1" placeholder="Name">
                        @error('vehicle_name')
                            {{$message}}
                        @enderror
                      </div>
                      <div class="form-group">
                        <label for="exampleInputEmail3">Brand</label>
                        <input type="text" value="{{$vehicle->brand}}" name="brand" class="form-control" id="exampleInputEmail3" placeholder="Email">
                        @error('brand')
                            {{$message}}
                        @enderror
                      </div>
                      <div class="form-group">
                        <label for="exampleInputPassword4">Model</label>
                        <input type="text" value="{{$vehicle->model}}" name="model" class="form-control" id="exampleInputPassword4" placeholder="Password">
                        @error('model')
                            {{$message}}
                        @enderror
                      </div>
                      <div class="form-group">
                        <label for="exampleSelectGender">Year</label>
                        <input type="text" value="{{$vehicle->year}}" name="year" class="form-control" id="exampleInputPassword4" placeholder="Password">
                        @error('year')
                            {{$message}}
                        @enderror
                      </div>
                      <div class="form-group">
                        <label>Vehicle Images</label>
                        <input type="file" name="images[]" multiple class="form-control">
                        @error('images')
                            {{$message}}
                        @enderror
                      </div>
                      <div class="form-group">
                        <label for="exampleInputCity1">Origin</label>
                        <input type="text" value="{{$vehicle->origin}}" name="origin" class="form-control" id="exampleInputCity1" placeholder="Location">
                        @error('origin')
                            {{$message}}
                        @enderror
                      </div>
                      <div class="form-group">
                        <label for="exampleTextarea1">Condition</label>
                        <select name="condition" id="" class="form-control">
                          <option value="">--Select Condition--</option>
                          <option {{$vehicle->condition=='accidental'?'selected':''}} value="accidental">Accidental</option>
                          <option {{$vehicle->condition=='faulty'?'selected':''}} value="faulty">Faulty</option>
                        </select>
                        @error('condition')
                            {{$message}}
                        @enderror
                      </div>
                      <div class="form-group">
                        <label for="exampleTextarea1">Odometer</label>
                        <input type="text" value="{{$vehicle->odometer}}" name="odometer" class="form-control" id="exampleInputCity1" placeholder="Location">
                        @error('odometer')
                            {{$message}}
                        @enderror
                      </div>
                      <div class="form-group">
                        <label for="exampleTextarea1">Current Mileage</label>
                        <input type="text" value="{{$vehicle->mileage}}" name="mileage" class="form-control" id="exampleInputCity1" placeholder="Location">
                        @error('mileage')
                            {{$message}}
                        @enderror
                      </div>
                      <div class="form-group">
                        <label for="exampleTextarea1">Color</label>
                        <input type="text" value="{{$vehicle->color}}" name="color" class="form-control" id="exampleInputCity1" placeholder="Location">
                        @error('color')
                            {{$message}}
                        @enderror
                      </div>
                      <div class="form-group">
                        <label for="exampleTextarea1">Fuel type</label>
                        <select name="fuel_type" id="" class="form-control">
                          <option value="">--Select Fuel--</option>
                          <option {{$vehicle->fuel_type=='petrol'?'selected':''}} value="petrol">Petrol</option>
                          <option {{$vehicle->fuel_type=='diesel'?'selected':''}} value="diesel">Diesel</option>
                          <option {{$vehicle->fuel_type=='cng'?'selected':''}} value="cng">CNG</option>
                          <option {{$vehicle->fuel_type=='electric'?'selected':''}} value="electric">ELectric</option>
                        </select>
                        @error('fuel_type')
                            {{$message}}
                        @enderror
                      </div>
                      <div class="form-group">
                        <label for="exampleTextarea1">Vehicle No.</label>
                        <input type="text" value="{{$vehicle->vehicle_no}}" name="vehicle_no" class="form-control" id="exampleInputCity1" placeholder="Location">
                        @error('vehicle_no')
                            {{$message}}
                        @enderror
                      </div>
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