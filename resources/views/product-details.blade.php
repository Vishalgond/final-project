@include('include.header');
<!--featured-cars start -->
<section id="featured-cars" class="featured-cars">
    <div class="container">
        <div class="section-header">
            <p>checkout <span>the</span> featured cars</p>
            <h2>featured cars</h2>
        </div><!--/.section-header-->
        <!--new-cars start -->
		<section id="new-cars" class="new-cars">
			<div class="container-fluid carousel px-0 mb-5 pb-5">
                <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                    <ol class="carousel-indicators">
                        <li data-bs-target="#carouselId" data-bs-slide-to="0" class="active" aria-current="true" aria-label="First slide"></li>
                        <li data-bs-target="#carouselId" data-bs-slide-to="1" aria-label="Second slide"></li>
                    </ol>
                    <div class="carousel-inner" role="listbox">
                        @php
                            $images = json_decode($vehicle->images);
                        @endphp
                        @foreach ($images as $key =>$image)
                        <div class="carousel-item {{$key==0 ? 'active' :''}}">
                            <img src="{{'storage/'.$image}}" class="img-fluid w-100" alt="First slide">
                        </div>
                        @endforeach
                    </div>
                    <button class="carousel-control-prev btn btn-primary border border-2 border-start-0 border-primary" type="button" data-bs-target="#carouselId" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next btn btn-primary border border-2 border-end-0 border-primary" type="button" data-bs-target="#carouselId" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>

		</section><!--/.new-cars-->
		<!--new-cars end -->

        <div clas="section container">

            <div class="row">
                <div class="col-md-12" style="background:silver">
                    <h2 class="text-center">Product Description:</h2>
                    <p style="margin-left:10px">Vehicle Name: {{$vehicle->vehicle_name}}</p>
                    <p style="margin-left:10px">Brand Name: {{$vehicle->brand}}</p>
                    <p style="margin-left:10px">model Name: {{$vehicle->model}}</p>
                    <p style="margin-left:10px">Year Of Manufacturing: {{$vehicle->year}}</p>
                    <p style="margin-left:10px">Origin: {{$vehicle->origin}}</p>
                    <p style="margin-left:10px">Condition: {{$vehicle->condition}}</p>
                    <p style="margin-left:10px">Odometer: {{$vehicle->odometer}}</p>
                    <p style="margin-left:10px">Mileage: {{$vehicle->mileage}}</p>
                    <p style="margin-left:10px">Color: {{$vehicle->color}}</p>
                    <p style="margin-left:10px">Fuel Type: {{$vehicle->fuel_type}}</p>
                    <p style="margin-left:10px">Vehicle no: {{$vehicle->vehicle_no}}</p>
                    <p style="margin-left:10px">Owner Name: {{$seller->name}}</p>
                    <p style="margin-left:10px">Owner Phone: {{$seller->phone}}</p>
                    <p style="margin-left:10px">Owner Email: {{$seller->email}}</p>
                </div>
            </div>

        </div>

@include('include.footer');