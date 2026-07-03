<?php
 
namespace App\Http\Requests;
 
use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
 
class StoreProjectRequest extends FormRequest {
    public function authorize(): bool {
        return $this->user()->can('create', Project::class);
    }
 
    public function rules(): array {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:activo,pausado,finalizado'],
        ];
    }
 
    public function messages(): array {
        return [
            'name.required' => 'El nombre del proyecto es obligatorio.',
            'status.in' => 'El estado debe ser activo, pausado o finalizado.',
        ];
    }
}
 
