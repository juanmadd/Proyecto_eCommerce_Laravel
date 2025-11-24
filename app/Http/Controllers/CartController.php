<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;

class CartController extends Controller
{
    public function show(Request $request){
        $carrito = $request->session()->get('cart', null);
        return view('cart.show',compact('carrito'));
    }

    public function add(Product $product, Request $request){
        $carrito = $request->session()->get('cart', null);
        $carrito->add($product);
        return view('cart.show',compact('carrito'));
    }

    public function remove(Product $product,Request $request){
        $carrito = $request->session()->get('cart', null);
        $carrito->remove($product);
        return view('cart.show',compact('carrito'));
    }

    public function removeAll(Product $product,Request $request){
        $carrito = $request->session()->get('cart', null);
        $carrito->removeAll($product);
        return view('cart.show',compact('carrito'));
    }

    public function operate(string $sOperation, Product $product, Request $request){
        switch($sOperation){
            case('add'):
                CartController::add($product,$request);
                return view('cart.show',compact('carrito'));
            break;
            case('remove'):
                CartController::remove($product,$request);
                return view('cart.show',compact('carrito'));
            break;
            case('removeAll'):
                CartController::removeAll($product,$request);
                return view('cart.show',compact('carrito'));
            break;
        }
    }
}
