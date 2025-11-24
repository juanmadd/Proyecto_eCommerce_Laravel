
@extends ('templates.master')

@section('content-center')
<div class="container">

    <div class="row p-3">
      <p class="text-start fs-2 fw-bold">Ofertas del dia</p>

      @foreach ($aProduct_offering as $product)
      <div class="col">
          <div class="card" style="width: 12rem;">
          <a href="/product/{{$product->id}}"><img src="{{$product->imgUrl}}" class="card-img-top" alt="..."></a>
          <div class="card-body">
              <h5 class="card-title">{{$product->name}}</h5>
              <p class="card-text">{{$product->description}}</p>
              <p class="card-text">Precio:{{$product->price}}€</p>
              <p class="card-text">Descuento:{{$product->discountPercent}}%</p>
              <a href="/product/{{$product->id}}" class="btn btn-primary">Ver producto</a>
          </div>
          </div>
      </div>
      @endforeach
    </div>

    <div class="row p-3">
    <p class="text-start fs-2 fw-bold">Nuevos</p>
    @foreach ($aProduct_new as $product)
    <div class="col">
        <a href="/product/{{$product->id}}">
        <div class="card" style="width: 18rem;">
          <img src="{{$product->imgUrl}}" class="card-img-top" alt="...">
          <div class="card-body">
            <h5 class="card-title">{{$product->id}}</h5>
            <h5 class="card-title">{{$product->name}}</h5>
            <p class="card-text">{{$product->description}}</p>
            <p class="card-text">Precio:{{$product->price}}€</p>
            @if($product->HasDiscount())
             <p class="card-text">Descuento:{{$product->discountPercent}}%</p>
            @endif
            <a href="/product/{{$product->id}}" class="btn btn-primary">Ver producto</a>
          </div>
        </div>
        </a>
    </div>
    @endforeach

</div>
@endsection

@section('content-right')
<div class="p-1 mt-3 w-100">
          <ol class="list-group list-group-numbered">
            <li class="list-group-item d-flex justify-content-between align-items-start">
              <div class="ms-2 me-auto">
                <div class="fw-bold">Lo mas vendido</div>
                Cras justo odio
              </div>
              <span class="badge bg-primary rounded-pill">14</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-start">
              <div class="ms-2 me-auto">
                <div class="fw-bold">Novedades </div>
                Cras justo odio
              </div>
              <span class="badge bg-primary rounded-pill">14</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-start">
              <div class="ms-2 me-auto">
                <div class="fw-bold">Ofertas</div>
                Cras justo odio
              </div>
              <span class="badge bg-primary rounded-pill">14</span>
            </li>
          </ol>

        </div>
@endsection

