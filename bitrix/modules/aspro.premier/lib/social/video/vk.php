<?php

namespace Aspro\Premier\Social\Video;

use Aspro\Premier\Social;
use Bitrix\Main\Localization\Loc;

class VK extends Social\Vk implements Social\Interface\Video
{
    use Social\Traits\Video;

    protected array $options;
    protected string $groupName = '';

    public function __construct(array $options)
    {
        parent::__construct($options['api_token'], $options['count']);
        $this->options = $options;
    }

    public function getVideo(): array
    {
        $this->checkApiToken();

        if ($this->error) {
            return $this->getErrorArray($this->error);
        }

        $requestBody = [
            'METHOD' => 'video.get',
            'PARAMS' => [
                'owner_id' => "-{$this->options['channel_id']}",
                'extended' => '1',
                'offset' => '0',
            ],
        ];

        if ($this->options['playlist_id']) {
            $requestBody['PARAMS']['album_id'] = $this->options['playlist_id'];
        }

        $result = $this->getFormatResult($requestBody);

        if ($result['error']) {
            return $result;
        }

        if (empty($result['response']['items'])) {
            return $this->getErrorArray('NO_ITEMS_FOUND');
        }

        $this->setGroupName($result);

        $this->items = $this->filterRestrictedVideo($result['response']['items']);

        $totalItems = count($this->items);
        $itemsRemaining = $result['response']['count'] - $this->count_post;
        if ($totalItems < $this->count_post && $itemsRemaining > 0) {
            $this->requestAdditionalItems($requestBody, $totalItems);
        }

        $this->normalizeResults([
            'title' => 'TITLE',
            'image,2,url' => 'IMAGE',
            'adding_date' => 'DATE',
            'player' => 'SRC',
            'duration' => 'duration',
            'id' => 'ID',
        ]);

        $this->modifyItems();

        return $this->items;
    }

    protected function modifyItems()
    {
        if ($this->items) {
            foreach ($this->items as &$item) {
                $item['ORIGIN_SRC'] = "https://vk.com/video-{$this->options['channel_id']}_{$item['ID']}";

                $item['DURATION'] = $this->formatDuration($item['duration']);
            }
        }
    }

    protected function setGroupName(array $result)
    {
        if (!empty($result['response']['groups'][0]['screen_name'])) {
            $this->groupName = $result['response']['groups'][0]['screen_name'];
        }
    }

    public function getRightLinkBase(): string
    {
        return "https://vk.com/video/@{$this->groupName}";
    }

    protected function filterRestrictedVideo(array $items): array
    {
        return array_filter(
            $items,
            fn ($item) => ($item['privacy_view']['category'] ?? 'all') === 'all'
        );
    }

    protected function requestAdditionalItems(array $requestBody, int $totalItems)
    {
        $requestBody['PARAMS']['offset'] += $this->count_post;
        $result = $this->getFormatResult($requestBody);
        if (empty($result['response']['items'])) {
            return;
        }

        $this->items = array_merge(
            $this->items,
            $this->filterRestrictedVideo($result['response']['items'])
        );

        $totalItems = count($this->items);
        if ($totalItems >= $this->count_post) {
            $this->items = array_slice($this->items, 0, $this->count_post);

            return;
        }

        $itemsRemaining = $result['response']['count'] - $totalItems;
        if ($itemsRemaining > 0) {
            $this->requestAdditionalItems($requestBody, $totalItems);
        }
    }
}
