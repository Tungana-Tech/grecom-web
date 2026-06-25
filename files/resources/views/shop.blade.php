@include('./layouts/head')

@include('./layouts/header')

<div class="py-5 text-center hero-div">
	
	<h4 class="fw-bold color-1">{{__("SHOP")}}</h4>

</div>


<section class="py-5 text-center hero-div">

<div class="container">

	<div class="row justify-content-center">

	@foreach ($products as $p)
    <div class="col-md-3 mb-4">
        <div class="card h-100 shadow-sm">

            {{-- Product Image --}}
            <div class="ratio ratio-1x1">
                <img 
                    src="{{ asset('assets/product-images/' . $p->image) }}" 
                    class="card-img-top object-fit-cover" 
                    alt="{{ $p->name }}"
                >
            </div>

            <div class="card-body d-flex flex-column">
                
                {{-- Product Name --}}
                <h6 class="fw-bold mb-1">{{ $p->name }}</h6>

                {{-- Price --}}
                <p class="color-3 fw-semibold mb-2">
                    {{$global_currency}} {{ number_format($p->price) }}
                </p>

                {{-- Description --}}
                <p class="text-muted small flex-grow-1">
                    {{ Str::limit($p->description, 80) }}
                </p>


                 {{-- Source --}}
                <p class="text-muted small flex-grow-1">
                    {{ $p->province_name}} , {{$p->city_name}}
                </p>

                {{-- Buy Button --}}
                <a href="/buy-product/{{$p->id}}" class="btn btn-1 btn-sm w-100">
                   {{__("Buy Now")}}
                </a>

            </div>
        </div>
    </div>
@endforeach


		
	</div>
	
</div>


</section>




@include('./layouts/footer')
@include('./layouts/foot')

