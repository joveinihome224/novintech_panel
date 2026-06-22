<?php
namespace NovinTech\AdminBuilder\Core\Admin\app\Http\Controllers;
use Illuminate\Routing\Controller;
use NovinTech\AdminBuilder\Core\Admin\app\Builders\AdminTable;

class AdminController extends Controller
{
    public function index()
    {
        $table = AdminTable::make('admin_list');
        return view("core-admin::index",["table"=>$table]);
    }
}
