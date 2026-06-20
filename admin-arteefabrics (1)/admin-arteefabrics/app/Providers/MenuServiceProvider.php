<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Menu;
use Lavary\Menu\Facade as MenuFacade;
use App\Models\Menu as MenuModel;
class MenuServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // MenuFacade::make('MainMenu', function($menu) {
        //         $menuItems = MenuModel::whereNull('parent_id')->orderBy('order')->get();

        //     foreach ($menuItems as $item) {
        //         $menuItem = $menu->add($item->title, ['url' => $item->url]);

        //         // Add children if exists
        //         foreach ($item->children as $child) {
        //             $menuItem->add($child->title, ['url' => $child->url]);
        //         }
        //     }
        // });
    }
}
