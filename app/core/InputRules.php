<?php

declare(strict_types=1);

// New passwords: letters and numbers only. Mobile numbers are checked by Validator.
class InputRules
{
    public static function apply(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            self::check();
        }
        ob_start(static function (string $html): string {
            if (str_contains($html, '</body>')) {
                return str_replace('</body>', self::script() . '</body>', $html);
            }
            // Some pages, like the sign-up forms, have no </body> tag.
            return str_contains($html, '<input') ? $html . self::script() : $html;
        });
    }

    private static function check(): void
    {
        // Login also posts "password", so only check it when an account is being made.
        $fields = ['new_password'];
        if (isset($_POST['confirm_password']) || isset($_POST['rider_code'])) {
            $fields[] = 'password';
        }
        foreach ($fields as $field) {
            $value = (string) ($_POST[$field] ?? '');
            if ($value !== '' && !preg_match('/^[A-Za-z0-9]+$/D', $value)) {
                self::reject('Password may only use letters and numbers.');
            }
        }
    }

    private static function reject(string $message): void
    {
        http_response_code(422);
        exit('<meta name="viewport" content="width=device-width, initial-scale=1"><p>' . $message
            . '</p><button onclick="history.back()">Go back</button>');
    }

    private static function script(): string
    {
        return <<<'HTML'
<script>
document.querySelectorAll('input[type="password"]').forEach(function (el) {
    var f = el.form;
    var isNew = el.name === 'new_password' || el.name === 'confirm_password'
        || (el.name === 'password' && f && f.querySelector('[name="confirm_password"], [name="rider_code"]'));
    if (!isNew) return;
    el.addEventListener('input', function () { el.value = el.value.replace(/[^A-Za-z0-9]/g, ''); });
});
</script>
HTML;
    }
}
