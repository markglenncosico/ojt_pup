<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

/** Superadmin form: create a School Coordinator or a Supervisor account. */
class StaffAccountRequest extends FormRequest {
    public function authorize(): bool { return $this->user()?->role === 'superadmin'; }
    public function rules(): array {
        $base = ['role'=>'required|in:coordinator,supervisor','name'=>'required|max:100','email'=>'required|email|unique:users,email','password'=>'required|min:8'];
        return $base + match ($this->input('role')) {   // each role has its own required fields
            'supervisor' => ['company_id'=>'required|exists:companies,id','position'=>'required|max:100','contact_no'=>'required|max:30'],
            'coordinator' => ['employee_no'=>'required|max:30|unique:coordinator_profiles','department'=>'required|max:100'],
            default => [],
        };
    }
}
