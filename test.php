<?php

require_once 'vendor/autoload.php';

use ustadev\geminiTTS\client\GeminiClient;
use ustadev\geminiTTS\tts\GeminiTts;
use ustadev\geminiTTS\tts\SingleSpeakerRequest;
use ustadev\geminiTTS\tts\MultiSpeakerRequest;
use ustadev\geminiTTS\contract\VoiceInterface;
use ustadev\geminiTTS\helpers\PromptBuilder;
use Dotenv\Dotenv;

// Load .env file
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Initialize with API key from .env
$client = new GeminiClient($_ENV['GEMINI_API_KEY']);
$tts = new GeminiTts($client);

// Single speaker simple
$audio = $tts->singleSpeaker(new SingleSpeakerRequest("Say cheerfully: Have a wonderful day!", VoiceInterface::KORE));
$audio->save('out.wav');

// Single speaker styled
// $prompt = (new PromptBuilder())
//     ->setAudioProfile("Cheerful persona")
//     ->setDirectorNotes("Speak with enthusiasm");

// $audio = $tts->singleSpeaker(new SingleSpeakerRequest("Have a wonderful day!", VoiceInterface::KORE, $prompt));
// $audio->save('styled.wav');

// // Multi-speaker conversation
// $audio = $tts->multiSpeaker(new MultiSpeakerRequest([
//     ['speaker'=>'Joe', 'voice'=>VoiceInterface::KORE, 'text'=>"How's it going?"],
//     ['speaker'=>'Jane','voice'=>VoiceInterface::PUCK,'text'=>"Not too bad!"]
// ]));
// $audio->save('conversation.wav');

echo "Test completed. WAV files generated.\n";