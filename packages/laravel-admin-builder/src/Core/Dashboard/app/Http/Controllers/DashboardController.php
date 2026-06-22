<?php
namespace NovinTech\AdminBuilder\Core\Dashboard\app\Http\Controllers;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Route;

class DashboardController extends Controller
{
    public function index()
    {
        return view('core-dashboard::index');
    }
}
