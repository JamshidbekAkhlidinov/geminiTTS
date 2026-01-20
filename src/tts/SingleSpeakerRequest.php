<?php

namespace ustadev\geminiTTS\tts;

use ustadev\geminiTTS\helpers\PromptBuilder;

class SingleSpeakerRequest
{
    public string $text;
    public string $voice;
    public ?PromptBuilder $promptBuilder;

    public function __construct(string $text, string $voice, ?PromptBuilder $promptBuilder = null)
    {
        $this->text = $text;
        $this->voice = $voice;
        $this->promptBuilder = $promptBuilder;
    }

    public function getFullText(): string
    {
        if ($this->promptBuilder) {
            return $this->promptBuilder->build() . "\n" . $this->text;
        }
        return $this->text;
    }
}