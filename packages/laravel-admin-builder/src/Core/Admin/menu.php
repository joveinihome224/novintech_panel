<?php

use NovinTech\AdminBuilder\Services\Menu\Menu;
use NovinTech\AdminBuilder\Services\Menu\MenuItem;
return Menu::make()
    ->add(
        MenuItem::make(__("core-admin::menu.admin_management"))
            ->icon('fa-solid fa-users')
            ->route('admin.admins.index')
            ->sort(2)
    );

