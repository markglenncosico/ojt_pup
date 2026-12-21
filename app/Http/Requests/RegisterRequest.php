<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Student registration only. */
class RegisterRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'name'=>'required|max:100','email'=>'required|email|unique:users','password'=>'required|min:8|confirmed',
            'student_no'=>'required|max:30|unique:trainees','course'=>'required|max:100','year_level'=>'required|integer|between:1,6',
            'company_id'=>'required|exists:companies,id',
            'supervisor_id'=>['required', Rule::exists('supervisor_profiles','user_id')->where('company_id', $this->input('company_id'))],
        ];
    }
}
