<?php

namespace App\Http\Controllers;

use App\Models\JobVacancy;
use Illuminate\Http\Request;
use App\Http\Requests\JobVacancyRequest;
use App\Http\Requests\UpdateJobVacancyRequest;
use App\Models\Company;
use App\Models\JobCategory;


class JobVacancyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
    {
        //active

       $query = JobVacancy::latest();
       if(auth()->user()->role=='company-owner'){
        $query->where('company_id', auth()->user()->company->id);
       }
       //archived
       if ($request->input('archived')=='true') {

        $query->onlyTrashed();
       }
       $jobVacancies = $query->paginate(10)->onEachSide(1);

        return view('job_vacancies.index', compact('jobVacancies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    
{    $companies =Company::all();
    $jobCategories =JobCategory::all();

         return view('job_vacancies.create',compact('companies','jobCategories'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(JobVacancyRequest $request)
    {
         $validated = $request->validated();

         JobVacancy::create($request->validated());
         
         return redirect()->route('job_vacancies.index')->with('success', 'Job vacancy created successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $jobVacancy = JobVacancy::findOrFail($id);


        return view('job_vacancies.show', compact('jobVacancy'));
    }
    public function restore(string $id)
    {
        $jobVacancy = JobVacancy::withTrashed()->findOrFail($id);
        $jobVacancy->restore();
        return redirect()->route('job_vacancies.index',['archived' => 'true'])->with('success', 'Job vacancy restored successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    { 
           $companies =Company::all();
    $jobCategories =JobCategory::all();
          $jobVacancy = JobVacancy::findOrFail($id);
          
       return view('job_vacancies.edit',compact('jobVacancy','companies','jobCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateJobVacancyRequest $request, string $id)
    {
          $validated = $request->validated();

          $jobVacancy = JobVacancy::findOrFail($id);
        $jobVacancy->update($validated);
        if($request->query('redirectToList') === 'true'){
            return redirect()->route('job_vacancies.index',$id)->with('success', 'Job vacancy updated successfully.');
        }
        
        return redirect()->route('job_vacancies.index')->with('success', 'Job vacancy updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //cteate soft delete
        $jobVacancy = JobVacancy::findOrFail($id);
        $jobVacancy->delete();
        return redirect()->route('job_vacancies.index')->with('success', 'Job vacancy deleted successfully.');
    }
}
