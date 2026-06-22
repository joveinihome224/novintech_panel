<?php

use Illuminate\Support\Facades\Route;
use NovinTech\AdminBuilder\Services\Menu\Menu;
use NovinTech\AdminBuilder\Services\Menu\MenuItem;
return Menu::make()
    ->add(
        MenuItem::make(__("core-dashboard::menu.dashboard"))
            ->icon('ki-duotone ki-home')
            ->route('admin.index')
            ->sort(1)
    );

