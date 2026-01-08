<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\JobApplicationRequest;
use App\Http\Requests\UpdateJobApplicationRequest;

use App\Models\JobApplication;
class JobApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
    {
        //active
       $query = JobApplication::with('user','jobvacancy')->latest();
              if(auth()->user()->role=='company-owner'){
    //   هنجيب ال application علي كل شغلانه في الشركه عن طريق العلاقه بتاع ال job vacancy  مع ال company بالتالي نقدر نجيب ال Application 

          $query->whereHas('jobvacancy', function($query){
            $query->where('company_id', auth()->user()->company->id);
          });
       }
       //archived
       if ($request->input('archived')=='true') {

        $query->onlyTrashed();
       }
       $jobApplications = $query->paginate(10)->onEachSide(1);

        return view('job_applications.index', compact('jobApplications'));
    }

    /**
     * Show the form for creating a new resource.
     */


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $jobApplication = JobApplication::findOrFail($id);


        return view('job_applications.show', compact('jobApplication'));
    }
    public function restore(string $id)
    {
        $jobApplication = JobApplication::withTrashed()->findOrFail($id);
        $jobApplication->restore();
        return redirect()->route('job_applications.index',['archived' => 'true'])->with('success', 'Job application restored successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    { 
        $jobApplication = JobApplication::findOrFail($id);
        return view('job_applications.edit', compact('jobApplication'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateJobApplicationRequest $request, string $id)
    { 
        // update only status field
        $jobApplication = JobApplication::findOrFail($id);

        $jobApplication->update([
        'status' => $request->input('status'),
    ]);
    if ($request->query('redirectToList')=='false') {
        return redirect()->route('job_applications.show', $jobApplication->id)->with('success', 'Job application updated successfully.');
    } 
        return redirect()->route('job_applications.index')->with('success', 'Job application updated successfully.');
    
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //cteate soft delete
        $jobApplication = JobApplication::findOrFail($id);
        $jobApplication->delete();
        return redirect()->route('job_applications.index')->with('success', 'Job application deleted successfully.');
    }
}
