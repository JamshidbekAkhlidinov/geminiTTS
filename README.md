# Gemini TTS PHP Package

A PHP 7.4+ package for converting text to speech using Google's Gemini 2.5 Native TTS API.

## Installation

```bash
composer require ustadev/gemini-tts
```

Create a `.env` file in your project root with your Gemini API key:

```bash
cp .env.example .env
# Edit .env and add your GEMINI_API_KEY
```

## Usage

### Single Speaker

```php
use ustadev\geminiTTS\client\GeminiClient;
use ustadev\geminiTTS\tts\GeminiTts;
use ustadev\geminiTTS\tts\SingleSpeakerRequest;
use ustadev\geminiTTS\contract\VoiceInterface;

$client = new GeminiClient($_ENV['GEMINI_API_KEY']);
$tts = new GeminiTts($client);

$request = new SingleSpeakerRequest("Say cheerfully: Have a wonderful day!", VoiceInterface::KORE);
$audio = $tts->singleSpeaker($request);
$audio->save('out.wav');
```

### Single Speaker with Prompt Builder

```php
use ustadev\geminiTTS\helpers\PromptBuilder;

$prompt = (new PromptBuilder())
    ->setAudioProfile("Cheerful persona")
    ->setDirectorNotes("Speak with enthusiasm and warmth");

$request = new SingleSpeakerRequest("Have a wonderful day!", VoiceInterface::KORE, $prompt);
$audio = $tts->singleSpeaker($request);
$audio->save('styled.wav');
```

### Multi Speaker

```php
use ustadev\geminiTTS\tts\MultiSpeakerRequest;

$speakers = [
    ['speaker' => 'Joe', 'voice' => VoiceInterface::KORE, 'text' => "How's it going?"],
    ['speaker' => 'Jane', 'voice' => VoiceInterface::PUCK, 'text' => "Not too bad!"]
];

$request = new MultiSpeakerRequest($speakers);
$audio = $tts->multiSpeaker($request);
$audio->save('conversation.wav');
```

## Requirements

- PHP 7.4+
- Composer
- Gemini API Key

## License

MIT# geminiTTS
