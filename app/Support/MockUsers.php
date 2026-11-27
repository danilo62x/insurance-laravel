<?php

namespace App\Support;

/**
 * Mock authentication (mirrors insurance/react stores/auth.ts).
 *
 * Any non-empty email/password logs in. A suggested demo account
 * (corretor@seguros.com / demo123) is shown on the login screen.
 */
class MockUsers
{
    public const DEMO_EMAIL = 'corretor@seguros.com';
    public const DEMO_PASSWORD = 'demo123';

    /**
     * @return array{id:int,name:string,email:string,role:string,brokerage:string}|null
     */
    public function authenticate(string $email, string $password): ?array
    {
        if ($email === '' || $password === '') {
            return null;
        }

        $isDemo = $email === self::DEMO_EMAIL;
        $handle = explode('@', $email)[0] ?: 'Corretor';
        $raw = trim(preg_replace('/[._-]/', ' ', $handle)) ?: 'Corretor';
        $name = $isDemo ? 'Corretor Demo' : ucfirst($raw);

        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Corretor',
            'brokerage' => 'Seguros Brasil Corretora',
        ];
    }

    /** @return array<string,mixed> */
    public function register(string $name, string $email): array
    {
        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Corretor',
            'brokerage' => 'Seguros Brasil Corretora',
        ];
    }
}
