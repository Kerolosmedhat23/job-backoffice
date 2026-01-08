<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Http\Requests\JobCaregoryRequest;
use App\Http\Requests\CompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\JobApplication;
use Symfony\Component\Console\Descriptor\ApplicationDescription;
class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
    {
        //active
       $query = Company::latest();

       //archived
       if ($request->input('archived')=='true') {

        $query->onlyTrashed();
       }
       $companies = $query->paginate(2)->onEachSide(1);

        return view('companies.index', compact('companies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {    $industries =['Technology','Finance','Healthcare','Education','Retail','Manufacturing','Hospitality','Transportation','Real Estate','Entertainment']; 
         return view('companies.create', compact('industries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CompanyRequest $request)
    {
            $validated = $request->validated();
        //create owner 
     $owner=   User::create([
            'name' => $validated['owner_name'],
            'email' => $validated['owner_email'],
            'password' => Hash::make($validated['owner_password']),
            'role' => 'company-owner',
            'email_verified_at' => now(),
        ]);
        if(!$owner){
   return redirect()->route('companies.index')->with('error', 'Failed to create company owner.');
        }
    
        //create company
        Company::create([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'industry' => $validated['industry'],
            'website' => $validated['website'] ?? null,
            'owner_id' => $owner->id ,
        ]);
        return redirect()->route('companies.index')->with('success', 'Company  created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id = null )
    { 
        $company = $this->getcompany($id);
    // $applications = JobApplication::with('user')->whereIn('job_vacancy_id', $company->jobVacancies->pluck('id'))->get();
     // بص هنا في العلاقه اليفوق دي عندك ال id بتاع comany مربوط  بال jobvacancy يعني في foreign key موجود في جدول ال jobvacancies هو هو ال company_id تمام ادي اول حاجه قدرت اجيب بيها ال jobvacancies اللي بتاعت ال company دي و بالتالي قدرت اجيب id ال jobvacancies الي مربوط او يساوي ال job_vacancy_id اللي في جدول ال job_applications فلما بقيت اقدر اجيب كل ال applications اللي ليها علاقه بال company دي

        return view('companies.show', compact('company'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id=null)
    {  
        $company = $this->getcompany($id);

          
       return view('companies.edit',compact('company'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCompanyRequest $request, string $id=null)
    {
          $validated = $request->validated();

$company = $this->getcompany($id);
        $company->update($validated);
        //update owner password if provided
        if(!empty($validated['password'])){
            $owner = User::findOrFail($company->owner_id);
            $owner->password = Hash::make($validated['password']);
            $owner->save();
        }
        if(auth()->user()->role =='company-owner'){
            return redirect()->route('my-company.show')->with('success', 'Company updated successfully.');
        }
        return redirect()->route('companies.index')->with('success', 'Company updated successfully.');
    }
        public function restore(string $id)
    {
        $company = Company::withTrashed()->findOrFail($id);
        $company->restore();
        return redirect()->route('companies.index',['archived' => 'true'])->with('success', 'Company restored successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //cteate soft delete
        $company = Company::findOrFail($id);
        $company->delete();
        return redirect()->route('companies.index')->with('success', 'Company deleted successfully.');
    }
 private function getcompany(string $id=null){
              if ($id) {
              $company = Company::findOrFail($id);
          } 
              //for company-owner to edit their company
              return Company::where('owner_id', auth()->user()->id)->firstOrFail();
         
        }
}
