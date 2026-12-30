<?php

namespace App\Http\Controllers;

use App\Application\LireCalendrier;
use DateTimeImmutable;
use Illuminate\Http\Request;

class CalendrierController extends Controller
{
    public function index(Request $request, LireCalendrier $action)
    {
        $calendrier = $action->executer(
            $request->user()->role,
            (string) $request->query('date', ''),
            (string) $request->query('vue', 'jour'),
            new DateTimeImmutable()
        );

        return view('admin.calendrier', ['calendrier' => $calendrier]);
    }
}