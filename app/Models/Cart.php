<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class Cart extends Model
{
    use HasFactory;
    
       public $htItem = array(
            "id"  => array(
                "id" => "",
                "name" => "",
                "description" => "",
                "imgUrl" => "",
                "price"=>"",
                "quantity"=>"",
            )
        );

        public int $iTotalItems = 0;
        public float $dTotalPrice = 0;

        public function __construct(Cart $cart = null) //cart nulo por defecto.
        {
            if($cart != null)
            {
                $this->htItem = $cart->htItem;
                $this->iTotalItems =  $cart->iTotalItems;
                $this->dTotalPrice = $cart->dTotalPrice;
            }
        }

        public function add(Product $product){  
            //Comprobar si existe el producto array_key_exists
            //Si existe, se añade al carro
            if(!array_key_exists($product->id,$this->htItem)){
                $this->htItem[$product->id] = array(
                    "id"=> $product->id,
                    "name"=> $product->name,
                    "description" => $product->description ,
                    "imgUrl" => $product->imgUrl,
                    "price"=>$product->price,
                    "quantity"=>1,
                );
            }
            else
            {
                $this->htItem[$product->id]['quantity'] =$this->htItem[$product->id]['quantity'] + 1;
            }
            $this->iTotalItems = $this->iTotalItems + 1;
            $this->dTotalPrice = $this->dTotalPrice + $this->htItem[$product->id]['price'];
        }

        public function remove(Product $product){
            if(array_key_exists($product->id,$this->htItem) && $this->htItem[$product->id]['quantity'] > 0 ){
                $this->iTotalItems -= 1;
                $this->dTotalPrice -= $this->htItem[$product->id]['price'];
                $this->htItem[$product->id]['quantity'] -= 1;
            }
        }

        public function removeAll(Product $producto){
            if(array_key_exists($producto->id,$this->htItem)){
                $this->iTotalItems -= $this->htItem[$producto->id]['quantity'];
                $this->dTotalPrice -= ($this->htItem[$producto->id]['quantity']) * ($this->htItem[$producto->id]['price']);
                unset($this->htItem[$producto->id]);
            }
        }
}