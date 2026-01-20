<?php

namespace ustadev\geminiTTS\tts;

use ustadev\geminiTTS\exception\GeminiTtsException;

class MultiSpeakerRequest
{
    public array $speakers;

    public function __construct(array $speakers)
    {
        if (count($speakers) > 2) {
            throw new GeminiTtsException("Multi-speaker supports up to 2 speakers");
        }
        $this->speakers = $speakers;
    }

    public function getTranscript(): string
    {
        $transcript = '';
        foreach ($this->speakers as $speaker) {
            $transcript .= "{$speaker['speaker']}: {$speaker['text']}\n";
        }
        return $transcript;
    }
}