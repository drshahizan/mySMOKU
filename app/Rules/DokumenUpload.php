<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class DokumenUpload implements ValidationRule
{
    public function __construct(private array $extensions, private array $mimeRules)
    {
    }

    public static function rules(string $rules): array
    {
        $remainingRules = ['bail'];
        $mimeRules = [];
        $extensions = [];

        foreach (explode('|', $rules) as $rule) {
            if (str_starts_with($rule, 'mimes:')) {
                $extensions = explode(',', substr($rule, 6));
                $mimeRules[] = $rule;
            } elseif (str_starts_with($rule, 'mimetypes:')) {
                $mimeRules[] = $rule;
            } elseif ($rule !== 'bail') {
                $remainingRules[] = $rule;
            }
        }

        $remainingRules[] = new self($extensions, $mimeRules);

        return $remainingRules;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $valid = false;

        if ($value instanceof UploadedFile && $value->isValid()) {
            $extension = strtolower($value->getClientOriginalExtension());

            if (in_array($extension, $this->extensions, true)) {
                if ($extension === 'pdf') {
                    $valid = $this->validPdf($value);
                } else {
                    // Preserve the existing image and spreadsheet MIME restrictions.
                    $valid = Validator::make(['dokumen' => $value], ['dokumen' => $this->mimeRules])->passes();
                }
            }
        }

        if (!$valid) {
            $formats = strtoupper(implode(', ', $this->extensions));
            $fail("Fail :attribute mesti dalam format {$formats} yang sah.");
        }
    }

    private function validPdf(UploadedFile $file): bool
    {
        if (!in_array($file->getMimeType(), ['application/pdf', 'application/octet-stream'], true)) {
            return false;
        }

        $handle = fopen($file->getRealPath(), 'rb');
        if ($handle === false) {
            return false;
        }

        try {
            // Leading whitespace or a BOM can make a PDF appear as octet-stream.
            $header = fread($handle, 1024);
            if ($header === false || fseek($handle, max(0, $file->getSize() - 1024)) !== 0) {
                return false;
            }

            $trailer = stream_get_contents($handle);

            return $trailer !== false
                && preg_match('/\A(?:\xEF\xBB\xBF)?[\x00\t\n\f\r ]*%PDF-[12]\.\d\b/', $header) === 1
                && preg_match('/%%EOF\s*\z/', $trailer) === 1;
        } finally {
            fclose($handle);
        }
    }
}
