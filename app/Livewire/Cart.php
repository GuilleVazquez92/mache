<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Cart as CartModel;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use Livewire\Attributes\On;

class Cart extends Component
{
    public $cartItems = [];
    public $addedProducts = []; // array temporal para selects
    public $callNumber;
    public $order_type = 1;
    private $currency_symbol;

    public function mount()
    {
        $this->loadCart();
        $this->currency_symbol = config('settings.currency_symbol');
        $this->callNumber = 1;
    }

    public function loadCart()
    {
        $this->cartItems = CartModel::with('product')
            ->where('user_id', auth()->user()->id)
            ->orderBy('id','DESC')
            ->get()
            ->map(function($item) {
                $item->added_products = $item->added ?? [];
                $item->removed_products = $item->removed ?? [];
                return $item;
            });
    }

    public function render()
    {
        $allProducts = Product::all();
        return view('livewire.cart', [
            'cartItems' => $this->cartItems,
            'currency_symbol' => $this->currency_symbol,
            'allProducts' => $allProducts
        ]);
    }

    #[On('cartUpdated')]
    public function updateCart() { $this->loadCart(); }

    #[On('cartUpdatedFromItem')]
    public function cartUpdatedFromItem() { $this->loadCart(); }

    // Eliminar ítem principal
    public function removeItem($itemId)
    {
        CartModel::where('id', $itemId)->delete();
        $this->loadCart();
    }

    public function addExtra($itemId)
    {
        $productId = $this->addedProducts[$itemId] ?? null;
        if(!$productId) return;

        $product = Product::find($productId);
        $cartItem = CartModel::find($itemId);

        $added = $cartItem->added ?? [];
        $added[] = [
            'product_id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'tax' => $product->tax,
            'quantity' => 1,
        ];

        $cartItem->added = $added;
        $cartItem->save();

        $this->loadCart();
    }

    public function removeExtra($itemId, $index)
    {
        $cartItem = CartModel::find($itemId);
        $added = $cartItem->added ?? [];
        unset($added[$index]);
        $cartItem->added = array_values($added);
        $cartItem->save();

        $this->loadCart();
    }

  public function checkout()
{
    $total_price = 0;
    $customerId = session('customer_id');
    if(empty($customerId)){
        return $this->dispatch('error', error:'Please select customer!');
    }

    if(!is_countable($this->cartItems) || count($this->cartItems)<1) return;

    $order = Order::create([
        'customer_id' => $customerId,
        'total_price' => $total_price,
        'call_number' => $this->callNumber,
        'order_type' => $this->order_type
    ]);

    foreach($this->cartItems as $item){
        $product = Product::find($item->product_id);

        // Calcular total del item principal
        $item_total = $item->price * $item->quantity;

        // Calcular totales de agregados
        $added_total = 0;
        $added_products = $item->added ?? [];
        foreach($added_products as $added){
            $added_total += ($added['price'] ?? 0) * ($added['quantity'] ?? 1);
        }

        $details = [
            'notes' => $item->notes ?? null,
            'added_products' => $added_products,
            'removed_products' => $item->removed ?? [],
        ];

        $order->items()->create([
            'name' => $item->name,
            'price' => $item->price,
            'tax' => $item->tax,
            'quantity' => $item->quantity,
            'product_id' => $item->product_id,
            'description' => json_encode($details),
        ]);

        // ✅ Sumar al total principal + agregados
        $total_price += $item_total + $added_total;
      
        // Actualizar stock del producto principal
        $product->quantity -= $item->quantity;
        $product->save();

        // Opcional: si querés restar stock de agregados también
        foreach($added_products as $added){
            $p = Product::find($added['product_id']);
            if($p) {
                $p->quantity -= $added['quantity'] ?? 1;
                $p->save();
            }
        }
    }

    $order->total_price = $total_price;
    //dd($order); 
    $order->save();

    CartModel::where('user_id', auth()->user()->id)->delete();

    $this->dispatch('checkout-completed');
    redirect(url('/admin/orders/'.$order->id.'/edit'));
}

}
