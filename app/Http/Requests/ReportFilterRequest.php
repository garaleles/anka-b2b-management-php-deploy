<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\ReportPeriod;
use App\Enums\ReportType;

class ReportFilterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'period' => ['nullable', 'string', Rule::in(ReportPeriod::values())],
            'startDate' => 'nullable|date|before_or_equal:endDate',
            'endDate' => 'nullable|date|after_or_equal:startDate',
            'type' => ['nullable', 'string', Rule::in(ReportType::values())],
        ];
    }

    /**
     * Get custom validation messages
     */
    public function messages(): array
    {
        return [
            'period.in' => 'Geçerli bir rapor periyodu seçiniz.',
            'startDate.date' => 'Başlangıç tarihi geçerli bir tarih olmalıdır.',
            'startDate.before_or_equal' => 'Başlangıç tarihi bitiş tarihinden önce veya eşit olmalıdır.',
            'endDate.date' => 'Bitiş tarihi geçerli bir tarih olmalıdır.',
            'endDate.after_or_equal' => 'Bitiş tarihi başlangıç tarihinden sonra veya eşit olmalıdır.',
            'type.in' => 'Geçerli bir rapor türü seçiniz.',
        ];
    }

    /**
     * Get validated data with defaults
     */
    public function getValidatedData(): array
    {
        $validated = $this->validated();
        
        // Set default period if not provided
        if (!isset($validated['period'])) {
            $validated['period'] = ReportPeriod::MONTHLY->value;
        }

        // If custom period but no dates provided, use monthly as fallback
        if ($validated['period'] === ReportPeriod::CUSTOM->value && 
            (!isset($validated['startDate']) || !isset($validated['endDate']))) {
            $validated['period'] = ReportPeriod::MONTHLY->value;
        }

        return $validated;
    }

    /**
     * Get date range based on period or custom dates
     */
    public function getDateRange(): array
    {
        $data = $this->getValidatedData();
        
        if ($data['period'] === ReportPeriod::CUSTOM->value && 
            isset($data['startDate']) && isset($data['endDate'])) {
            return [
                'start' => \Carbon\Carbon::parse($data['startDate'])->startOfDay(),
                'end' => \Carbon\Carbon::parse($data['endDate'])->endOfDay(),
            ];
        }

        $period = ReportPeriod::from($data['period']);
        return $period->getDateRange();
    }
}
