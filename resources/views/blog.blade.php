@include('include.header') 
        
        <!-- Page Header Start -->
        <div class="container-fluid page-header py-5">
            <div class="container text-center py-5">
                <h1 class="display-2 text-white mb-4 animated slideInDown">Blog Post</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-0 animated slideInDown">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Pages</a></li>
                        <li class="breadcrumb-item text-white" aria-current="page">Blog Post</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Page Header End -->


        <!-- Blog Start -->
        <div class="container-fluid py-5">
            <div class="container py-5">
                <div class="text-center mb-5 wow fadeInUp" data-wow-delay=".3s">
                    <h5 class="mb-2 px-3 py-1 text-dark rounded-pill d-inline-block border border-2 border-primary">Our Blog</h5>
                    <h1 class="display-5">Latest Blog & News</h1>
                </div>
                <div class="owl-carousel blog-carousel wow fadeInUp" data-wow-delay=".5s">
                    @foreach($vehicle as $key=>$item)
                    @php
                        $image = json_decode($item->images)
                    @endphp
                    <div class="blog-item">
                        <a href="{{route('pdp',['productId'=>$item->id])}}">
                            <img src="{{'storage/'.$image[0]}}" class="img-fluid w-100 rounded-top" alt="">
                            <div class="rounded-bottom bg-light">
                                <div class="d-flex justify-content-between p-4 pb-2">
                                    <h4>INR 100000</h4>
                                </div>
                                <div class="px-4 pb-0">
                                    <p>{{$item->year}} - {{$item->odometer}}</p>
                                    <p>{{$item->vehicle_name.' '.$item->year.' '.$item->fuel_type}}</p>
                                    <small>{{$item->origin}}</small>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <!-- Blog End -->
        @include('include.footer') 