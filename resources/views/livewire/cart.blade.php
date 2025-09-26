<div>
    @if (session()->has('error'))
        <p class="text-red-500">{{ session('error') }}</p>
    @endif

    <div class="overflow-x-auto md:overflow-x-none">
        <table class="min-w-[600px] min-w-full border border-gray-300">
            <thead>
                <tr class="bg-gray-200">
                    <th class="px-2 py-2 border border-gray-400 text-left w-3/5 dark:text-gray-800">Item</th>
                    <th class="px-2 py-2 border border-gray-400 text-center w-1/6 dark:text-gray-800">Precio</th>
                    <th class="px-2 py-2 border border-gray-400 text-center w-1/6 dark:text-gray-800">(%)</th>
                    <th class="px-2 py-2 border border-gray-400 text-center w-1/6 dark:text-gray-800">Cantidad</th>
                    <th class="px-2 py-2 border border-gray-400 text-center w-1/6 dark:text-gray-800">Total</th>
                    <th class="px-2 py-2 border border-gray-400 text-center w-1/6 dark:text-gray-800">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @if(!is_countable($cartItems) || count($cartItems) < 1)
                    <tr class="min-h-32">
                        <td class="p-4" colspan="6">Add Items.</td>
                    </tr>
                @else
                    @php
                        $total_price = 0;
                        $total_tax = [];
                        $grand_total = 0;
                    @endphp

                    @foreach($cartItems as $item)
                        @php
                            $tax = $item->tax;
                            $item_total = $item->price * $item->quantity;
                            $tax_amount = ($item_total * $tax) / 100;
                            $item_total_with_tax = $item_total + $tax_amount;
                            $total_price += $item_total;
                            $total_tax[$tax] = ($total_tax[$tax] ?? 0) + $tax_amount;
                            $grand_total += $item_total_with_tax;

                            if(!empty($item->added_products)){
                            foreach($item->added_products as $added){
                                $added_total = ($added['price'] ?? 0) * ($added['quantity'] ?? 1);
                                $added_tax = ($added_total * ($added['tax'] ?? 0)) / 100;
                                $total_price += $added_total;
                                $total_tax[$added['tax'] ?? 0] = ($total_tax[$added['tax'] ?? 0] ?? 0) + $added_tax;
                                $grand_total += $added_total + $added_tax;
                            }
                        }
                        @endphp

                        <!-- Item principal -->
                        <tr class="bg-white">
                            <td>{{ $item->name }}</td>
                            <td class="text-center">{{ $currency_symbol }}{{ number_format($item->price,2) }}</td>
                            <td class="text-center">{{ $item->tax }}%</td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-center">{{ $currency_symbol }}{{ number_format($item->price * $item->quantity,2) }}</td>
                            <td class="text-center">
                                <button wire:click="removeItem({{ $item->id }})" class="text-red-500">Eliminar</button>
                            </td>
                        </tr>

                        <!-- Form para agregar productos extra -->
                        <tr>
                            <td colspan="6" class="px-4 py-1">
                                <label class="font-semibold">Agregar productos:</label>
                                <select wire:model="addedProducts.{{ $item->id }}" class="border rounded px-2 py-1">
                                    <option value="">Seleccionar</option>
                                    @foreach($allProducts as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }} - {{ $currency_symbol }}{{ $p->price }}</option>
                                    @endforeach
                                </select>
                                <button wire:click="addExtra({{ $item->id }})" class="bg-blue-500 text-white px-2 py-1 rounded ml-2">Agregar</button>
                            </td>
                        </tr>

                        <!-- Listado de productos agregados -->
                        @if(!empty($item->added_products))
                            @foreach($item->added_products as $k => $added)
                                <tr class="border-l-4 border-green-500 bg-green-50">
                                    <td class="pl-6">+ {{ $added['name'] }}</td>
                                    <td class="text-center">{{ $currency_symbol }}{{ number_format($added['price'],2) }}</td>
                                    <td class="text-center">{{ $added['tax'] ?? 0 }}%</td>
                                    <td class="text-center">{{ $added['quantity'] ?? 1 }}</td>
                                    <td class="text-center">{{ $currency_symbol }}{{ number_format(($added['price']*($added['quantity']??1)),2) }}</td>
                                    <td class="text-center">
                                        <button wire:click="removeExtra({{ $item->id }}, {{ $loop->index }})" class="text-red-500">Eliminar</button>
                                    </td>
                                </tr>
                            @endforeach
                        @endif

                    @endforeach

                    <!-- Subtotal -->
                    <tr class="border-gray-400 border">
                        <td colspan="3" class="px-4 py-2 border-r text-right font-semibold">Subtotal</td>
                        <td colspan="3" class="px-4 py-2 text-center font-semibold">{{ $currency_symbol }}{{ number_format($total_price, 2) }}</td>
                    </tr>

                    <!-- Grand Total -->
                    <tr class="bg-gray-100 border-gray-400 border">
                        <td colspan="3" class="px-4 py-2 border-r text-right font-bold">Grand Total</td>
                        <td colspan="3" class="px-4 py-2 text-center font-bold">{{ $currency_symbol }}{{ number_format($grand_total, 2) }}</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <!-- Número de llamador -->
    <div class="mb-4 w-48 relative">
        <label class="font-semibold block mb-1">Número de llamador:</label>
        <select wire:model="callNumber" class="block w-full border rounded px-3 py-2 pr-8 bg-white appearance-none focus:outline-none focus:ring-2 focus:ring-blue-500">
            @for ($i = 1; $i <= 10; $i++)
                <option value="{{ $i }}">{{ $i }}</option>
            @endfor
        </select>
    </div>

    <!-- Tipo de pedido -->
    <div class="mb-4 w-48 relative">
        <label class="font-semibold block mb-1">Tipo de pedido:</label>
        <select wire:model="order_type" class="block w-full border rounded px-3 py-2 pr-8 bg-white appearance-none focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="1">Local</option>
            <option value="2">Delivery</option>
        </select>
    </div>

    <!-- Botón de checkout -->
    <button wire:click="checkout" wire:loading.attr="disabled" class="bg-green-500 rounded text-white px-4 py-2 mt-3">
        <span wire:loading.remove wire:target='checkout'>Save</span>
        <span wire:loading wire:target='checkout' class="w-4 h-4 border-2 border-t-red-100 border-transparent rounded-full animate-spin"></span>
    </button>
</div>
