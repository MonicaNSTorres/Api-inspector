<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class AnalyzeApiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'url' => ['required', 'max:2048'],
            'method' => ['required', 'in:GET,POST,PUT,PATCH,DELETE'],
            'headers' => ['nullable', 'string'],
            'body' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'url.required' => 'Informe a URL da API.',
            'url.max' => 'A URL é muito longa.',
            'method.required' => 'Selecione um método HTTP.',
            'method.in' => 'Método HTTP inválido.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $url = trim((string) $this->input('url'));

            if ($url === '') {
                return;
            }

            if (! filter_var($this->normalizeUrl($url), FILTER_VALIDATE_URL)) {
                $validator->errors()->add('url', 'Digite uma URL válida.');
            }

            $headers = trim((string) $this->input('headers'));
            if ($headers !== '') {
                $lines = preg_split('/\r\n|\r|\n/', $headers);

                foreach ($lines as $index => $line) {
                    if (trim($line) === '') {
                        continue;
                    }

                    if (! str_contains($line, ':')) {
                        $validator->errors()->add(
                            'headers',
                            'Headers inválidos. Use o formato "Chave: Valor", um por linha.'
                        );
                        break;
                    }
                }
            }

            $body = trim((string) $this->input('body'));
            $method = strtoupper((string) $this->input('method'));

            if ($body !== '' && in_array($method, ['POST', 'PUT', 'PATCH'], true)) {
                json_decode($body, true);

                if (json_last_error() !== JSON_ERROR_NONE) {
                    $validator->errors()->add(
                        'body',
                        'O body precisa ser um JSON válido para este MVP.'
                    );
                }
            }
        });
    }

    private function normalizeUrl(string $url): string
    {
        if (! str_starts_with($url, 'http://') && ! str_starts_with($url, 'https://')) {
            return 'https://' . $url;
        }

        return $url;
    }
}