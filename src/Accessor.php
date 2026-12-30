<?php 

namespace MM\Meros\Shop;

use Illuminate\Support\Facades\Facade;

class Accessor extends Facade {
    protected static function getFacadeAccessor() {
        return MerosShop::class;
    }
}