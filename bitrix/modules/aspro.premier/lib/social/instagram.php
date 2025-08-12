<?php

namespace Aspro\Premier\Social;

class Instagram extends Base
{
    public const API_URL = 'https://graph.instagram.com/me/';

    public function __construct($token, $count = 10)
    {
        parent::__construct($token, $count);
    }

    protected function getFormatResult(array $arOptions = [])
    {
        $arConfig = $arOptions;
        if (!$arConfig['PARAMS']) {
            $arConfig['PARAMS'] = [];
        }

        $arConfig['PARAMS']['limit'] = $this->count_post;

        return $this->getRequest($this->prepareURLString($arOptions));
    }

    public function getPosts(array $arOptions = [])
    {
        $this->checkApiToken();

        if ($this->error) {
            return [
                'ERROR' => 'Y',
                'MESSAGE' => $this->error,
            ];
        }

        return $this->getFormatResult([
            'METHOD' => 'media',
            'FIELDS' => 'id,caption,media_url,permalink,username,timestamp,thumbnail_url',
        ]);
    }

    public function getUser()
    {
        $this->checkApiToken();

        if ($this->error) {
            return $this->error;
        }

        return $this->getFormatResult(['METHOD' => 'users/static']);
    }

    public function getTag($tag)
    {
        $this->checkApiToken();

        if ($this->error) {
            return $this->error;
        }

        return $this->getFormatResult(['METHOD' => 'tag/'.$tag.'/media/recent']);
    }
}
