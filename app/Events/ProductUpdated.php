<?php
namespace App\Events;

use App\Models\Product;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;

class ProductUpdated
{
    use Dispatchable, SerializesModels;

    public $action;
    public $product;

    public function __construct($action, Product $product)
    {
        $this->action = $action;
        $this->product = $product;

        // Http::post('http://localhost:3000', [
        //     'type' => $this->action, // 'created'
        //     'product' => $this->product->toArray()
        // ]);


        Http::post('http://192.168.10.61:3000', [
            'type' => $this->action,
            'product' => $this->product,
        ]);


    }
}
