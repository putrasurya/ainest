<?php

namespace Extensions\VideoDescription;

trait TraitTurnToEmbedUrl
{
    public string $inputUrl = '';
    public string $previewUrl = '';

    public function generatePreviewUrl()
    {
        if ($this->isYoutubeUrl()) {
            $this->previewUrl = $this->turnAnyYoutubeUrlToEmbedUrl();
        } else if ($this->isVimeoUrl()) {
            $this->previewUrl = $this->turnAnyVimeoUrlToEmbedUrl();
        } else if ($this->isDailymotionUrl()) {
            $this->previewUrl = $this->turnAnyDailyMotionUrlToEmbedUrl();
        } else {
            $this->previewUrl = '';
            return false;
        }
        return true;
    }

    public function isYoutubeUrl()
    {
        // return true if the input url is a youtube url
        return preg_match('/^(https?\:\/\/)?(www\.)?(youtube\.com|youtu\.?be)\/.+$/', $this->inputUrl);
    }

    public function isVimeoUrl()
    {
        // return true if the input url is a vimeo video url
        return preg_match('/^(https?\:\/\/)?(www\.)?(vimeo\.com)\/.+$/', $this->inputUrl);
    }

    public function isDailymotionUrl()
    {
        // return true if the input url is a dailymotion video url
        return preg_match('/^(https?\:\/\/)?(www\.)?(dailymotion\.com)\/.+$/', $this->inputUrl);
    }

    public function turnAnyYoutubeUrlToEmbedUrl()
    {
        // using regex, we will turn any youtube url format to get the video Id
        $videoId = '';
        if (preg_match('/youtube\.com\/watch\?v=([^\&\?\/]+)/', $this->inputUrl, $id)) {
            $videoId = $id[1];
        } else if (preg_match('/youtube\.com\/embed\/([^\&\?\/]+)/', $this->inputUrl, $id)) {
            $videoId = $id[1];
        } else if (preg_match('/youtube\.com\/v\/([^\&\?\/]+)/', $this->inputUrl, $id)) {
            $videoId = $id[1];
        } else if (preg_match('/youtu\.be\/([^\&\?\/]+)/', $this->inputUrl, $id)) {
            $videoId = $id[1];
        }

        // return embed url format with the video Id
        return 'https://www.youtube.com/embed/' . $videoId;
    }

    public function turnAnyVimeoUrlToEmbedUrl()
    {
        // using regex, we will turn any vimeo url format to get the video Id
        $videoId = '';
        if (preg_match('/vimeo\.com\/([0-9]+)/', $this->inputUrl, $id)) {
            $videoId = $id[1];
        }

        // return embed url format with the video Id
        return 'https://player.vimeo.com/video/' . $videoId;
    }

    public function turnAnyDailyMotionUrlToEmbedUrl()
    {
        // using regex, we will turn any dailymotion url format to get the video Id
        $videoId = '';
        if (preg_match('/dailymotion\.com\/video\/([0-9a-zA-Z]+)/', $this->inputUrl, $id)) {
            $videoId = $id[1];
        }

        // return embed url format with the video Id
        return 'https://www.dailymotion.com/embed/video/' . $videoId;
    }
}