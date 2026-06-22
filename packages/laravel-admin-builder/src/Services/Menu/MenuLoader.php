<?php

namespace NovinTech\AdminBuilder\Services\Menu;

class MenuLoader
{
    public function load(): Menu
    {
        $menu = Menu::make();
        $items = [];

        /* ------------------------------------------
         | 1) INTERNAL MODULE MENUS
         |-------------------------------------------
        */
        foreach (glob(__DIR__ . '/../../Core/*/menu.php') as $file) {
            if (!file_exists($file)) {
                continue;
            }

            $moduleMenu = require $file;

            if ($moduleMenu instanceof Menu) {
                $items = array_merge($items, $moduleMenu->getItems());
            }
        }

        /* ------------------------------------------
         | 2) EXTERNAL MODULE MENUS
         |-------------------------------------------
        */
        foreach (glob(base_path('Modules/*/menu.php')) as $file) {
            if (!file_exists($file)) {
                logger()->warning("Menu file not found: {$file}");
                continue;
            }

            $moduleMenu = require $file;

            if (!$moduleMenu instanceof Menu) {
                logger()->warning("Invalid menu returned from: {$file}");
                continue;
            }

            $items = array_merge($items, $moduleMenu->getItems());
        }

        /* ------------------------------------------
         | 3) GROUPING LOGIC
         |-------------------------------------------
        */
        $parents = [];
        $grouped = [];

        foreach ($items as $item) {

            if ($item->getIndex()) {
                $parents[$item->getIndex()] = $item;
            }

            if ($item->getGroup()) {
                $grouped[$item->getGroup()][] = $item;
            }
        }

        /* ------------------------------------------
         | 4) Build FINAL menu tree
         |-------------------------------------------
        */
        foreach ($parents as $index => $parentItem) {

            $hardChildren  = $parentItem->children;
            $extraChildren = $grouped[$index] ?? [];

            // sort children
            $hardChildren  = collect($hardChildren)->sortBy('sort')->values()->all();
            $extraChildren = collect($extraChildren)->sortBy('sort')->values()->all();

            // priority: first hard children, then grouped children
            $parentItem->children = array_merge($hardChildren, $extraChildren);

            $menu->add($parentItem);
        }

        /* ------------------------------------------
         | 5) Standalone menu items (no index/no group)
         |-------------------------------------------
        */
        foreach ($items as $item) {
            if (!$item->getIndex() && !$item->getGroup()) {
                $menu->add($item);
            }
        }

        return $menu;
    }
}
