<?php

namespace App\Service;

use App\Entity\Token;
use App\Entity\User;
use Random\RandomException;

readonly class TokenService
{

    /**
     * @throws RandomException
     */
    public function generateRawToken(int $bytes = 32): string
    {
        return bin2hex(random_bytes($bytes));
    }


    public function hashToken(string $rawToken): string
    {
        return hash('sha256', $rawToken);
    }


    /**
     * @throws RandomException
     */
    public function createToken(User $user, ?string $deviceInfo = null, ?string $ipAddress = null): array
    {
        $rawToken = $this->generateRawToken();

        $token = new Token()
            ->setUser($user)
            ->setTokenHash($this->hashToken($rawToken))
            ->setDeviceInfo($deviceInfo)
            ->setIpAddress($ipAddress);

        return [
            'rawToken' => $rawToken,
            'token'    => $token,
        ];
    }


    public function verifyToken(string $rawToken, Token $token): bool
    {
        return hash_equals($token->getTokenHash(), $this->hashToken($rawToken))
            && $token->isValid();
    }
}
