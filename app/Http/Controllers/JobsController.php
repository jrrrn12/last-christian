<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Tag;
use Illuminate\Http\Request;

class JobsController extends Controller
{
    public function index()
    {
        $jobs = Job::with(['employer', 'tags'])->latest()->paginate(10);
        return view('jobs.index', compact('jobs'));
    }

    public function create()
    {
        $tags = Tag::all();
        return view('jobs.create', compact('tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'min:3'],
            'salary' => ['required'],
        ]);

        $job = Job::create([
            'title' => $request->title,
            'salary' => $request->salary,
            'employer_id' => 1,
        ]);

        if ($request->filled('tags')) {
            $job->tags()->attach($request->tags);
        }

        return redirect()->route('jobs.index');
    }

    public function show(Job $job)
    {
        $job->load(['employer', 'tags']);
        return view('jobs.show', compact('job'));
    }

    public function edit(Job $job)
    {
        $tags = Tag::all();
        return view('jobs.edit', compact('job', 'tags'));
    }

    public function update(Request $request, Job $job)
    {
        $request->validate([
            'title' => ['required', 'min:3'],
            'salary' => ['required'],
        ]);

        $job->update([
            'title' => $request->title,
            'salary' => $request->salary,
        ]);

        if ($request->filled('tags')) {
            $job->tags()->sync($request->tags);
        } else {
            $job->tags()->detach();
        }

        return redirect()->route('jobs.show', $job);
    }

    public function destroy(Job $job)
    {
        $job->delete();
        return redirect()->route('jobs.index');
    }
}
