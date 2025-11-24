<?php

namespace Tests\Unit;

//use PHPUnit\Framework\TestCase;
use Tests\TestCase;
use App\Models\Cart;
use App\Models\Product;

class CartTest extends TestCase
{
    /**
     * A basic unit test example.
     *
     * @return void
     */
    public static $cart;

   
    static function InitializeCart()
    {
        self::$cart = new Cart();
        $product = Product::find(2);
        self::$cart->add($product);
    } 

    public function testConstructor()
    {
        $cart = new Cart();
        $this->assertTrue($cart->htItem['id']['id']=="");
        $this->assertTrue($cart->iTotalItems == 0);
        $this->assertTrue($cart->dTotalPrice == 0);
    }

    public function testAdd(){
        $this->InitializeCart(); //El 2 ya se añade en la inicializacion
        $product1 = Product::find(1);
        $product2 = Product::find(2);
        $product3 = Product::find(4);
        self::$cart->add($product1);
        self::$cart->add($product3);
        
        $this->assertTrue(self::$cart->htItem[$product1->id]['id']==1);
        $this->assertTrue(self::$cart->htItem[$product2->id]['id']==2);
        $this->assertTrue(self::$cart->htItem[$product3->id]['id']==4);
        $this->assertTrue(self::$cart->htItem[$product2->id]['name']=="Silla clarita de saucedo");
        $this->assertTrue(self::$cart->htItem[$product2->id]['description']=="Silla ocre de un increible color capaz de decorar tu habitacion.");
        $this->assertTrue(self::$cart->htItem[$product2->id]['imgUrl']=="https://i.ytimg.com/vi/vgzwX7i-v5k/maxresdefault.jpg");
        $this->assertTrue(self::$cart->htItem[$product2->id]['price']==12.99);
        $this->assertTrue(self::$cart->htItem[$product2->id]['quantity']==1);
        $this->assertTrue(self::$cart->iTotalItems == 3);
        //$this->assertTrue(self::$cart->dTotalPrice == self::$cart->htItem[$product->id]['price']); 
    }

    public function testRemove(){
        $this->InitializeCart();
        $product = Product::find(2);
        self::$cart->add($product);
        self::$cart->remove($product);

        $this->assertTrue(self::$cart->htItem[$product->id]['id']==2);
        $this->assertTrue(self::$cart->htItem[$product->id]['name']=="Silla clarita de saucedo");
        $this->assertTrue(self::$cart->htItem[$product->id]['description']=="Silla ocre de un increible color capaz de decorar tu habitacion.");
        $this->assertTrue(self::$cart->htItem[$product->id]['imgUrl']=="https://i.ytimg.com/vi/vgzwX7i-v5k/maxresdefault.jpg");
        $this->assertTrue(self::$cart->htItem[$product->id]['price']==12.99);
        $this->assertTrue(self::$cart->htItem[$product->id]['quantity']==1);
        $this->assertTrue(self::$cart->iTotalItems == 1);
        $this->assertTrue(self::$cart->dTotalPrice == self::$cart->htItem[$product->id]['price']); 
    }

    public function testRemoveAll(){
        $this->InitializeCart();
        $product = Product::find(2);
        self::$cart->removeAll($product);

        $this->assertTrue(!array_key_exists($product->id,self::$cart->htItem));
        $this->assertTrue(self::$cart->iTotalItems == 0);
        $this->assertTrue(self::$cart->dTotalPrice == 0); 
    }
}
