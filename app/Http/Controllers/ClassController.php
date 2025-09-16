<?php

namespace App\Http\Controllers;

use App\Models\ClassModel;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function create()
    {
        return view('classes.form');
    }
    
    public function edit($id)
    {
        $class = ClassModel::with(['teacher', 'students'])->findOrFail($id);
        
        // Verificar permisos
        if (auth()->user()->cannot('update', $class)) {
            abort(403);
        }
        
        return view('classes.form', compact('class'));
    }
}