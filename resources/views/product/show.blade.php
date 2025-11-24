@extends ('templates.master')

@section('content-center')
    <div class="card" style="width: 18rem;">
        <img src="{{$product->imgUrl}}" class="card-img-top" alt="...">
        <div class="card-body">
        <h5 class="card-title">{{$product->id}}</h5>
            <h5 class="card-title">{{$product->name}}</h5>
            <p class="card-text">{{$product->description}}</p>
            <p class="card-text">Precio:{{$product->price}}€</p>
            <p class="card-text">Nombre de la empresa:{{$product->Company->name}}</p>
            @if($product->HasDiscount())
             <p class="card-text">Descuento:{{$product->discountPercent}}%</p>
            @endif
            <a type="button" href="{{route('cart.add', $product->id)}}" class="btn btn-outline-success">Añadir</a>
        </div>
    </div>
@endsection