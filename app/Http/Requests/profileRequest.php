<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class profileRequest extends FormRequest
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
        $rules = [
            'address' => 'nullable|string|max:255',
            'phone' => 'sometimes|numeric|digits:10',
            'bio' => 'nullable|string'  
        ];
        
        if($this->isMethod('post')){
            $rules['user_id'] = ['required|exists:users,id'];
        }

        if($this->isMethod('put') || $this->isMethod('patch')){
            $rules['user_id'] = ['sometimes','exists:users,id'];
        }
        return $rules;
    }
}
