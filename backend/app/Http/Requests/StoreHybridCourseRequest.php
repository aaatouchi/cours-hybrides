<?php

namespace App\Http\Requests;

use App\Enums\AttendanceMode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreHybridCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'pointage_start_hour' => ['required', 'date_format:H:i'],
            'heure_debut' => ['required', 'date_format:H:i', 'after_or_equal:pointage_start_hour'],
            'heure_fin' => ['required', 'date_format:H:i', 'after:heure_debut'],
            'tolerance' => ['required', 'integer', 'min:0', 'max:180'],
            'attendance_mode' => ['required', Rule::in(['normal', 'bicheck'])],
            'exit_capture_window' => [Rule::requiredIf(fn () => $this->input('attendance_mode') === AttendanceMode::Bicheck->value), 'nullable', 'integer', 'between:1,120'],
            'tracking_method' => ['required', Rule::in(['biostar', 'qr_code'])],
            'annee_universitaire' => ['required', 'string', 'max:20'],
            'etablissement_id' => ['required', 'exists:etablissements,id'],
            'promotion_id' => ['required', 'exists:promotions,id'],
            'type_cours_id' => ['required', 'exists:type_cours,id'],
            'ville_id' => ['nullable', 'exists:villes,id'],
            'option_id' => ['nullable', 'exists:options,id'],
            'enseignant_id' => ['required', 'integer'],
            'enseignant_name' => ['nullable', 'string', 'max:255'],
            'salles_ids' => ['required', 'array', 'min:1'],
            'salles_ids.*' => ['exists:salles,id'],
            'group_ids' => ['array'],
            'group_ids.*' => ['exists:groups,id'],
        ];
    }
}

