
@extends ('templates.master')

@section('content-center')
<div class="container">

    <div class="row p-3">
      <p class="text-start fs-2 fw-bold">Tu carrito </p>
      <p class="text-start fs-2">Total: {{$carrito->dTotalPrice}}€</p>
      @foreach ($carrito->htItem as $product)
      @if($product['id'] != null)
        <ul class="list-group">
                <li class="list-group-item">
                <div class="card" style="width: 12rem;">
                <a href="/product/{{$product['id']}}"><img src="{{$product['imgUrl']}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title">{{$product['name']}}</h5>
                        <p class="card-text">{{$product['description']}}</p>
                        <p class="card-text">Precio:{{$product['price']}}€</p>
                        <p class="card-text">Cantidad:{{$product['quantity']}}</p>
                        <a href="/product/{{$product['id']}}" class="btn btn-primary">Ver producto</a>
                        <a href="/cart/add/{{$product['id']}}" class="btn btn-success">+</a>
                        <a href="/cart/remove/{{$product['id']}}" class="btn btn-danger">-</a>
                        <a href="/cart/removeAll/{{$product['id']}}" class="btn btn-danger">Eliminar</a>
                       </div>
                </div>
                </li>
        </ul>
      @endif
      @endforeach
    </div>

</div>
@endsection


