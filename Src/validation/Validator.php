<?php
namespace Src\validation;
class Validator{
    private array $data;
    private array $rules;
    private array $errors = [];

    public function __construct(array $data, array $rules)
    {
        $this->data = $data;
        $this->rules = $rules;
        $this->validate();
    }

    public static function make(array $data, array $rules): self
    {
        return new self($data, $rules);
    }

    private function validate(): void
    {
        foreach ($this->rules as $field => $ruleString) {
            $rules = explode('|', $ruleString);
            $value = $this->data[$field] ?? null;

            foreach ($rules as $rule) {
                $this->applyRule($field, $value, $rule);
            }
        }
    }

    private function applyRule(string $field, $value, string $rule): void
    {
        // Parse rule with parameters (e.g., "min:3")
        $parts = explode(':', $rule);
        $ruleName = $parts[0];
        $ruleParam = $parts[1] ?? null;

        switch ($ruleName) {
            case 'required':
                if (empty($value) && $value !== '0') {
                    $this->errors[$field][] = "The $field field is required.";
                }
                break;

            case 'min':
                if (!empty($value) && strlen($value) < (int)$ruleParam) {
                    $this->errors[$field][] = "The $field must be at least $ruleParam characters.";
                }
                break;

            case 'max':
                if (!empty($value) && strlen($value) > (int)$ruleParam) {
                    $this->errors[$field][] = "The $field must not exceed $ruleParam characters.";
                }
                break;

            case 'email':
                if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field][] = "The $field must be a valid email address.";
                }
                break;

            case 'enum':
                $allowedValues = explode(',', $ruleParam);
                if (!empty($value) && !in_array($value, $allowedValues, true)) {
                    $allowed = implode(', ', $allowedValues);
                    $this->errors[$field][] = "The $field must be one of: $allowed.";
                }
                break;
        }
    }
    public function fails(): bool {
        return !empty($this->errors);
    } public function passes(): bool
    {
        return empty($this->errors);
    } public function errors(): array
    {
        return $this->errors;
    }
}