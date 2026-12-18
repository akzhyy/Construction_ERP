<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display the Project Management Dashboard.
     */
    public function index()
    {
        return view('projects.dashboard');
    }

    /**
     * Show the Project Registration Form.
     */
    public function create()
    {
        return view('projects.create');
    }
}
