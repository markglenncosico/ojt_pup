<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingsRequest extends FormRequest {
    public function authorize(): bool { return $this->user() !== null; }
    public function rules(): array {
        return ['name'=>'required|max:100','email'=>['required','email',Rule::unique('users')->ignore($this->user()->id)],
                'password'=>'nullable|min:8|confirmed','current_password'=>'required_with:password|nullable|current_password'];
    }
}
