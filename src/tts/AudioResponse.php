<?php

namespace ustadev\geminiTTS\tts;

use ustadev\geminiTTS\audio\WavEncoder;

class AudioResponse
{
    public string $pcmData;

    public function __construct(string $pcmData)
    {
        $this->pcmData = $pcmData;
    }

    public function save(string $filename): void
    {
        $encoder = new WavEncoder();
        $wavData = $encoder->encode($this->pcmData);
        file_put_contents($filename, $wavData);
    }
}