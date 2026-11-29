<?php

namespace App\Http\Controllers;

use App\Application\Contracts\InventoryQueryRepository;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(InventoryQueryRepository $queries): View
    {
        return view('dashboard', ['data' => $queries->dashboard()]);
    }
}
