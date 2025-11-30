<?php

declare(strict_types=1);

namespace OCA\YandexTelemost\Service;

class TelemostService {
    private string $endpoint = 'https://telemost.yandex.ru/api/v1/conferences';

    /**
     * Создаёт встречу и возвращает ссылку
     *
     * @param string|null $title Название встречи (необязательно)
     * @param int|null    $durationMinutes Продолжительность в минутах (по умолч. 60)
     * @return string Ссылка на встречу
     */
    public function createConference(?string $title = null, ?int $durationMinutes = 60): string {
        $payload = [
            'permanent' => false,
        ];

        if ($title) {
            $payload['name'] = $title;
        }
        if ($durationMinutes) {
            $payload['duration'] = $durationMinutes * 60; // в секундах
        }

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $this->endpoint,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->getOAuthToken(), // см. ниже
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200 && $httpCode !== 201) {
            throw new \Exception("Telemost API error: $httpCode – $response");
        }

        $data = json_decode($response, true);
        return $data['join_link'] ?? $data['link'] ?? '';
    }

    private function getOAuthToken(): string {
        $config = \OC::$server->getConfig();
        $token = $config->getAppValue('yandextelemost', 'oauth_token', '');
        if (empty($token)) {
            throw new \Exception('OAuth token for Yandex Telemost not configured');
        }
        return $token;
    }
}