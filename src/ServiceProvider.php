<?php 

namespace MM\Meros\Shop;

use MM\Meros\App\Providers\PackageServiceProvider;

class ServiceProvider extends PackageServiceProvider {
    /** {@inheritDoc} */
    protected function init(): void {
        $this->app->singleton(MerosShop::class);
        $this->setPackageClass(MerosShop::class);
    }
}