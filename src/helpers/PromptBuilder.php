<?php

namespace ustadev\geminiTTS\helpers;

class PromptBuilder
{
    private string $audioProfile = '';
    private string $sceneDescription = '';
    private string $directorNotes = '';
    private string $transcript = '';

    public function setAudioProfile(string $profile): self
    {
        $this->audioProfile = $profile;
        return $this;
    }

    public function setSceneDescription(string $description): self
    {
        $this->sceneDescription = $description;
        return $this;
    }

    public function setDirectorNotes(string $notes): self
    {
        $this->directorNotes = $notes;
        return $this;
    }

    public function setTranscript(string $transcript): self
    {
        $this->transcript = $transcript;
        return $this;
    }

    public function build(): string
    {
        $parts = [];
        if ($this->audioProfile) {
            $parts[] = "Audio Profile: {$this->audioProfile}";
        }
        if ($this->sceneDescription) {
            $parts[] = "Scene Description: {$this->sceneDescription}";
        }
        if ($this->directorNotes) {
            $parts[] = "Director Notes: {$this->directorNotes}";
        }
        if ($this->transcript) {
            $parts[] = "Transcript: {$this->transcript}";
        }
        return implode("\n", $parts);
    }
}