<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class JobsController extends Controller
{
    public function index()
    {
        $jobs = Job::with(['employer', 'tags'])->paginate(10);

        return view('jobs', compact('jobs'));
    }

    public function show($id)
    {
        $job = Job::with(['employer', 'tags'])->findOrFail($id);

        return view('job', compact('job'));
    }
}
