<?php

namespace ustadev\geminiTTS\audio;

class WavEncoder
{
    private int $sampleRate = 24000;
    private int $channels = 1;
    private int $bitsPerSample = 16;

    public function encode(string $pcmData): string
    {
        $dataSize = strlen($pcmData);
        $fileSize = 36 + $dataSize;

        $header = pack(
            'VVVVVvvVVvvVV',
            0x52494646, // RIFF
            $fileSize,
            0x57415645, // WAVE
            0x666d7420, // fmt
            16, // Subchunk1Size
            1, // AudioFormat (PCM)
            $this->channels,
            $this->sampleRate,
            $this->sampleRate * $this->channels * $this->bitsPerSample / 8, // ByteRate
            $this->channels * $this->bitsPerSample / 8, // BlockAlign
            $this->bitsPerSample,
            0x64617461, // data
            $dataSize
        );

        return $header . $pcmData;
    }
}