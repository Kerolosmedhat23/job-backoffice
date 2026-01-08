<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobCategory;
use App\Http\Requests\JobCaregoryRequest;
use Illuminate\Auth\Access\Gate;
use App\Http\Requests\UpdatedJobCaregoryRequest;

class JobCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //active
       $query = JobCategory::latest();
       //archived
       if ($request->input('archived')=='true') {

        $query->onlyTrashed();
       }
       $categories = $query->paginate(2)->onEachSide(1);

        return view('job_categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('job_categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(JobCaregoryRequest $request)
    {
         $validated = $request->validated();

        JobCategory::create($validated);
        return redirect()->route('job_categories.index')->with('success', 'Job category created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $jobcategory = JobCategory::findOrFail($id);
        return view('job_categories.show', compact('jobcategory'));
    }
    public function restore(string $id)
    {
        $jobcategory = JobCategory::withTrashed()->findOrFail($id);
        $jobcategory->restore();
        return redirect()->route('job_categories.index',['archived' => 'true'])->with('success', 'Job category restored successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    { 
          $jobcategory = JobCategory::findOrFail($id);
          
       return view('job_categories.edit',compact('jobcategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatedJobCaregoryRequest $request, string $id)
    {
          $validated = $request->validated();

          $jobcategory = JobCategory::findOrFail($id);
        $jobcategory->update($validated);
        
        return redirect()->route('job_categories.index')->with('success', 'Job category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //cteate soft delete
        $jobcategory = JobCategory::findOrFail($id);
        $jobcategory->delete();
        return redirect()->route('job_categories.index')->with('success', 'Job category deleted successfully.');
    }
}
