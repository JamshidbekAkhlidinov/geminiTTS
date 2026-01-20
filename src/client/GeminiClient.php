<?php

namespace ustadev\geminiTTS\client;

use ustadev\geminiTTS\contract\ModelInterface;
use ustadev\geminiTTS\exception\GeminiTtsException;

class GeminiClient
{
    private string $apiKey;
    private string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/';

    public function __construct(string $apiKey)
    {
        $this->apiKey = $apiKey;
    }

    public function generateSingleSpeaker(string $text, string $voice, string $model = ModelInterface::GEMINI_2_5_FLASH_PREVIEW_TTS): string
    {
        $url = $this->baseUrl . "models/{$model}:generateContent?key={$this->apiKey}";

        $data = [
            'contents' => [
                [
                    'parts' => [
                        [
                            'text' => $text
                        ]
                    ]
                ]
            ],
            'generationConfig' => [
                'responseModalities' => ['audio'],
                'speechConfig' => [
                    'voiceConfig' => [
                        'prebuiltVoiceConfig' => [
                            'voiceName' => $voice
                        ]
                    ]
                ]
            ]
        ];

        return $this->sendRequest($url, $data);
    }

    public function generateMultiSpeaker(array $speakers, string $model = ModelInterface::GEMINI_2_5_FLASH_PREVIEW_TTS): string
    {
        // For multi-speaker, structure the prompt accordingly
        $text = 'TTS the following conversation';
        if (count($speakers) > 0) {
            $speakerNames = array_map(function($s) { return $s['speaker']; }, $speakers);
            $text .= ' between ' . implode(' and ', $speakerNames) . ':';
        }
        $text .= "\n";
        foreach ($speakers as $speaker) {
            $text .= "{$speaker['speaker']}: {$speaker['text']}\n";
        }

        $url = $this->baseUrl . "models/{$model}:generateContent?key={$this->apiKey}";

        $speakerVoiceConfigs = array_map(function($speaker) {
            return [
                'speaker' => $speaker['speaker'],
                'voiceConfig' => [
                    'prebuiltVoiceConfig' => [
                        'voiceName' => $speaker['voice']
                    ]
                ]
            ];
        }, $speakers);

        $data = [
            'contents' => [
                [
                    'parts' => [
                        [
                            'text' => $text
                        ]
                    ]
                ]
            ],
            'generationConfig' => [
                'responseModalities' => ['audio'],
                'speechConfig' => [
                    'multiSpeakerVoiceConfig' => [
                        'speakerVoiceConfigs' => $speakerVoiceConfigs
                    ]
                ]
            ]
        ];

        return $this->sendRequest($url, $data);
    }

    private function sendRequest(string $url, array $data): string
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            throw new GeminiTtsException("API request failed with code {$httpCode}: {$response}");
        }

        $result = json_decode($response, true);
        if (isset($result['candidates'][0]['content']['parts'][0]['inlineData']['data'])) {
            return base64_decode($result['candidates'][0]['content']['parts'][0]['inlineData']['data']);
        }

        throw new GeminiTtsException("Invalid API response");
    }
}