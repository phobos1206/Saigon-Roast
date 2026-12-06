<?php

/** Server-side validation of the checkout form (browser validation can always be bypassed). */
final class CheckoutValidator
{
    /** Vietnamese phone: 0xxxxxxxxx or +84xxxxxxxxx (regular expression, as in the PHP regex lesson). */
    const PHONE_PATTERN = '/^(0|\+84)[0-9]{9,10}$/';

    /** @return array{0: array, 1: array} [clean values, errors by field name] */
    public static function validate(array $input): array
    {
        $clean = [];
        foreach (['name', 'email', 'phone', 'address', 'city', 'note', 'payment_method'] as $field) {
            $value = isset($input[$field]) && is_string($input[$field]) ? trim($input[$field]) : '';
            $clean[$field] = $value;
        }
        $clean['phone'] = preg_replace('/[\s.\-]/', '', $clean['phone']);

        $errors = [];

        if ($clean['name'] === '' || mb_strlen($clean['name']) > 100) {
            $errors['name'] = 'Enter your full name (max 100 characters).';
        }
        if (!filter_var($clean['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($clean['email']) > 150) {
            $errors['email'] = 'Enter a valid email address.';
        }
        if (!preg_match(self::PHONE_PATTERN, $clean['phone'])) {
            $errors['phone'] = 'Enter a valid Vietnamese phone number, e.g. 0901234567 or +84901234567.';
        }
        if ($clean['address'] === '' || mb_strlen($clean['address']) > 255) {
            $errors['address'] = 'Enter your street address (max 255 characters).';
        }
        if ($clean['city'] === '' || mb_strlen($clean['city']) > 100) {
            $errors['city'] = 'Enter your city or province.';
        }
        if (mb_strlen($clean['note']) > 500) {
            $errors['note'] = 'The note can have at most 500 characters.';
        }
        if (!array_key_exists($clean['payment_method'], PaymentMethod::all())) {
            $errors['payment_method'] = 'Choose a payment method.';
        }

        return [$clean, $errors];
    }
}
