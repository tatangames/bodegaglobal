<?php

namespace App\Http\Controllers\Sistema;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ControlController extends Controller
{
    public function __construct(){
        $this->middleware('auth');
    }

    public function indexRedireccionamiento(){
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            return redirect()->route('admin.roles.index');
        }

        return redirect()->route('no.permisos.index');
    }

    public function indexSinPermiso(){
        return view('errors.403');
    }





}
