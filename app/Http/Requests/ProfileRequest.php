<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileRequest extends FormRequest {
    public function authorize(): bool { return $this->user() !== null; }
    public function rules(): array {
        $u = $this->user();
        $base = ['nickname'=>'nullable|max:50','bio'=>'nullable|max:300','avatar'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:10240','remove_avatar'=>'nullable|boolean'];
        return $base + match ($u->role) {   // role fields; company is managed by the coordinator
            'student' => ['student_no'=>['required','max:30',Rule::unique('trainees')->ignore($u->trainee->id)],'course'=>'required|max:100','year_level'=>'required|integer|between:1,6'],
            'supervisor' => ['position'=>'required|max:100','contact_no'=>'required|max:30'],
            'superadmin' => [],
            default => ['employee_no'=>['required','max:30',Rule::unique('coordinator_profiles')->ignore($u->coordinatorProfile->id)],'department'=>'required|max:100'],
        };
    }
}
