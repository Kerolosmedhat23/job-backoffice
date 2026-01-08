<?php

namespace Database\Seeders;

use App\Models\JobCategory;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\JobVacancy;
use App\Models\Company;
use App\Models\Resume;
use App\Models\JobApplication;
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
//seed admin user root
        User::firstOrCreate(['email' => 'admin@admin.com'],[
            'name' => 'Admin User',
            'role' => 'admin',
            'password' => Hash::make('12345678'),
            'email_verified_at' => now(),   

        ]);
        //seed data for testing
        $jobdata= Json_decode(file_get_contents(database_path('data/job_data.json')), true);
        $jobapplications= Json_decode(file_get_contents(database_path('data/job_applications.json')), true);

        foreach($jobdata['jobCategories'] as $category ){
            JobCategory::firstorcreate([
              'name' => $category,
            ]);
        }
        //create companies
        foreach($jobdata['companies'] as $company){
            //create company owner user
            $companyowner = User::firstOrCreate([
                'email' =>fake()->unique()->safeEmail(),
            ],[
                'name' => fake()->name(),
                'role' => 'company-owner',
                'password' => Hash::make('12345678'),
                'email_verified_at' => now(),   
            ]);
            Company::firstorcreate([
              'name' => $company['name'],],[
              'address' => $company['address'],
              'industry' => $company['industry'],
              'website' => $company['website'],
              'owner_id' => $companyowner->id,
            ]);
            }
        //create job vacancies
        foreach($jobdata['jobVacancies'] as $job){
            $company = Company::where('name',$job['company'])->firstOrFail();
            $category = JobCategory::where('name',$job['category'])->firstOrFail();
                JobVacancy::firstorcreate([
                  'title' => $job['title'],
                  'company_id' => $company->id,]
                  ,
                  [
                  'description' => $job['description'],
                  'salary' => $job['salary'],
                  'location' => $job['location'],
                  'employment_type' => $job['type'],
                  
                  'category_id' => $category->id,
                ]);
            }
            //create job_applications
            foreach($jobapplications['jobApplications'] as $application){
                //get random job vacancy
                $jobvacancy= JobVacancy::inRandomOrder()->first();

                $aplicant = User::firstOrCreate([
                    'email' => fake()->unique()->safeEmail(),
                ],[
                    'name' =>fake()->name(),
                    'role' => 'job-seeker',
                    'password' => Hash::make('12345678'),
                    'email_verified_at' => now(),   
                ]);
      //create resume
      $resume= Resume::create([
            'user_id' => $aplicant->id,
        
            'file_name' =>$application['resume']['filename'],
            'file_url' => $application['resume']['fileUri'],

           'contact_details'=> $application['resume']['contactDetails' ],
           'summary' => $application['resume']['summary' ],
           'experience' => $application['resume']['experience' ],
           'education' => $application['resume']['education' ],
           'skills' => $application['resume']['skills' ],
            
        ] 
      );
                //create job application
                JobApplication::firstorcreate([
                  'job_vacancy_id' => $jobvacancy->id,
                  'user_id' => $aplicant->id,
                ],
                [
                  'status' => $application['status'],
                  'AiGeneratedscore' => $application['aiGeneratedScore'],
                  'Aifeedback' => $application['aiGeneratedFeedback'],
                    'resume_id' => $resume->id,
               
                ]   
      );
    }
    }
}