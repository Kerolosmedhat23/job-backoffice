<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\JobApplication;

use function Symfony\Component\String\u;

use App\Models\JobVacancy;
class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          if(auth()->user()->role=='admin'){
        $analytics = $this->admincalculate();
          }else{
               $analytics = $this->companyOwnerCalculate();
          }
        
       
       return view('Dashboard.index', compact(['analytics']));
    }
    private function admincalculate()
    {
            //active users in last 30 days
        $activeusers = User::where('last_active', '>=', now()->subDays(30))->where('role', 'job-seeker')->count();
        //total jobs not archived
        $totaljobs = JobVacancy::whereNull('deleted_at')->count();
        //total applications not archived
        $totalApplications = JobApplication::whereNull('deleted_at')->count();
    

     $mostAppliedJobs = JobVacancy::withCount('jobapplication as total_count')->whereNull('deleted_at')->orderBy('total_count', 'desc')->limit(5)->get();
     $conversionRates = JobVacancy::withCount('jobapplication as total_count')
        ->whereNull('deleted_at')->having('total_count', '>', 0)->orderBy('total_count', 'desc')->limit(5)
        ->get()->map(function ($job) {
          $job->conversion_rate = $job->view_count > 0 ? round(($job->total_count / $job->view_count) * 100, 2) : 0;
            return $job;
        });
            $analytics = [
            'activeusers' => $activeusers,
            'totaljobs' => $totaljobs,
            'totalApplications' => $totalApplications,
            'mostAppliedJobs' => $mostAppliedJobs,
            'conversionRates' => $conversionRates,
        ];
    return $analytics;
    }
    private function companyOwnerCalculate()
    {
        $company = auth()->user()->company;
        // filter active users by applying to this company's job vacancies
        $activeusers = User::where('last_active', '>=', now()->subDays(30))->where('role', 'job-seeker')->whereHas('jobapplication', function ($query) use ($company) {
            $query->whereHas('jobvacancy', function ($q) use ($company) {
                $q->where('company_id', $company->id);
            });
            // $query->whereIn('job_vacancy_id', function ($q) use ($company) {
            //     $q->whereIn('id', $company->jobVacancies()->pluck('id'));
            // });
            //هو دخل علي اليوزرز تمام لقيبيعمل ابليكيشن تمام يعني في علاقه حلو كدا  و ف الابليكيشن علاقه مع الشغلانه تمام ف  منها قدر يستخدم الفورين كي بالي اسمه كمبني_ايدي عشان يساويه بالعلاقه الي مع الشركه ف يتساوي بالايدي  بتاعه و يقدر يجيب الشغل بتاع الشركه دي بالتحديد و منها يعرف الناس ال شافت الشغلانه دي و الوقت 
      })->count();
        
        $totaljobs = JobVacancy::where('company_id', $company->id)->whereNull('deleted_at')->count();
        $totalApplications = JobApplication::whereIn('job_vacancy_id', $company->jobVacancies()->pluck('id'))->whereNull('deleted_at')->count();
        $mostAppliedJobs =JobVacancy::withCount('jobapplication as total_count')
        ->where('company_id', $company->id)
        ->whereNull('deleted_at')
        ->orderBy('total_count', 'desc')
        ->limit(5)
        ->get();
       $conversionRates = JobVacancy::withCount('jobapplication as total_count')
        ->where('company_id', $company->id)
        ->whereNull('deleted_at')->having('total_count', '>', 0)->orderBy('total_count', 'desc')->limit(5)
        ->get()->map(function ($job) {
          $job->conversion_rate = $job->view_count > 0 ? round(($job->total_count / $job->view_count) * 100, 2) : 0;
            return $job;
        });
        $analytics = [
                   'activeusers' => $activeusers,
            'totaljobs' => $totaljobs,
            'totalApplications' => $totalApplications,
            'mostAppliedJobs' => $mostAppliedJobs,
            'conversionRates' => $conversionRates,

        ];
        return $analytics;
    }
}   