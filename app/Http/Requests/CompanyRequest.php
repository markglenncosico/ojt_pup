<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CompanyRequest extends FormRequest {
    public function authorize(): bool { return $this->user()?->role === 'coordinator'; }
    public function rules(): array {
        return ['name'=>['required','max:150',Rule::unique('companies','name')->ignore($this->route('company'))],'address'=>'nullable|max:255'];
    }
}
