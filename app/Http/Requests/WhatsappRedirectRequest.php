<?php

namespace App\Http\Requests;

use App\Enums\WhatsappClickSource;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WhatsappRedirectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'source' => ['nullable', Rule::enum(WhatsappClickSource::class)],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'color' => ['nullable', 'string', 'max:50'],
            'size' => ['nullable', 'string', 'max:20'],
        ];
    }

    public function source(): WhatsappClickSource
    {
        return $this->enum('source', WhatsappClickSource::class)
            ?? ($this->route('product') ? WhatsappClickSource::ProductPage : WhatsappClickSource::FloatingButton);
    }
}
