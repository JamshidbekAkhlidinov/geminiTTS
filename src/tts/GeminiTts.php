<?php

namespace ustadev\geminiTTS\tts;

use ustadev\geminiTTS\client\GeminiClient;
use ustadev\geminiTTS\contract\ModelInterface;

class GeminiTts
{
    private GeminiClient $client;

    public function __construct(GeminiClient $client)
    {
        $this->client = $client;
    }

    public function singleSpeaker(SingleSpeakerRequest $request, string $model = ModelInterface::GEMINI_2_5_FLASH_PREVIEW_TTS): AudioResponse
    {
        $pcm = $this->client->generateSingleSpeaker($request->getFullText(), $request->voice, $model);
        return new AudioResponse($pcm);
    }

    public function multiSpeaker(MultiSpeakerRequest $request, string $model = ModelInterface::GEMINI_2_5_FLASH_PREVIEW_TTS): AudioResponse
    {
        $pcm = $this->client->generateMultiSpeaker($request->speakers, $model);
        return new AudioResponse($pcm);
    }
}