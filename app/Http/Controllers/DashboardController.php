<?php

    namespace App\Http\Controllers;

    use App\Http\Controllers\Controller;
    use App\Models\ConsultaAghu;
    use Illuminate\Http\JsonResponse;

    class DashboardController extends Controller
    {
        public function index()
        {
            return view('consultas.dashboard');
        }

    }
