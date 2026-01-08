<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'salary' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'employment_type' => 'required|string|in:full-time,part-time,contract,temporary,internship',
            'company_id' => 'required|exists:companies,id',
            'category_id' => 'required|exists:job_categories,id',
        ];
    }
    public function messages(): array
    {
        return [
            'title.required' => 'The job title is required.',
            'description.required' => 'The job description is required.',
            'salary.required' => 'The salary is required.',
            'location.required' => 'The job location is required.',
            'employment_type.required' => 'The employment type is required.',
            'company_id.required' => 'The company is required.',
            'category_id.required' => 'The job category is required.',
        ];
    }
}
