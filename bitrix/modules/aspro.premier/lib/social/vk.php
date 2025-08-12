<?php

namespace Aspro\Premier\Social;

use Bitrix\Main\Localization\Loc;
use CPremier as Solution;

class Vk extends Base
{
    public const API_VERSION = 5.199;
    public const API_URL = 'https://api.vk.com/method/';

    protected array $items = [];
    protected array $groupInfo = [];

    public function __construct(?string $token = '', int $count = 10)
    {
        if (Solution::getFrontParametrValue('VK_API_METHOD') === 'ID') {
            $token = (new OAuth\VKID(SITE_ID))->getAccessToken();
        }

        parent::__construct($token, $count);
    }

    protected function getFormatResult(array $arOptions = []): array
    {
        $arConfig = $arOptions;
        if (!$arConfig['PARAMS']) {
            $arConfig['PARAMS'] = [];
        }

        $arConfig['PARAMS']['count'] = $this->count_post;
        $arConfig['PARAMS']['v'] = static::API_VERSION;

        return $this->getRequest($this->prepareURLString($arConfig));
    }

    public function getPosts(array $arOptions = [])
    {
        $this->checkApiToken();

        if ($this->error) {
            return [
                'error' => [
                    'error_msg' => $this->error,
                ],
            ];
        }

        $arDefaultOptions = [
            'OWNER_ID' => -1,
            'PARAMS' => [],
            'FIELDS' => [],
        ];
        $arConfig = array_merge($arDefaultOptions, $arOptions);

        $owner_id = $arConfig['OWNER_ID'];
        $fields = implode(',', $arConfig['FIELDS']);
        $params = array_merge([
            'owner_id' => $owner_id,
            'extended' => 1,
        ], $arConfig['PARAMS']);

        $result = $this->getFormatResult([
            'METHOD' => 'wall.get',
            'PARAMS' => $params,
            'FIELDS' => $fields,
        ]);

        if ($result['error']) {
            return $result;
        }

        if (empty($result['response']['items'])) {
            return [
                'error' => [
                    'error_msg' => Loc::getMessage('NO_ITEMS_AVAILABLE'),
                ],
            ];
        }

        $this->items = $result['response']['items'];
        $this->normalizeItems();
        $this->filterItems();

        if (count($this->items) < $this->count_post) {
            $params['offset'] = isset($params['offset'])
                ? $params['offset'] + $this->count_post
                : $this->count_post;

            $additionalItems = $this->getPosts($arConfig);
            if (empty($additionalItems['error'])) {
                $this->items = array_merge($this->items, $additionalItems);
            }
        } else {
            $this->setGroupInfo($result);
        }

        return array_slice($this->items, 0, $this->count_post);
    }

    protected function normalizeItems()
    {
        $this->items = array_map(function ($item) {
            if (isset($item['copy_history'])) {
                if (strlen($item['copy_history'][0]['text'] ?? '')) {
                    $item['text'] = $item['copy_history'][0]['text'];
                }
                if (isset($item['copy_history'][0]['attachments'])) {
                    $item['attachments'] = $item['copy_history'][0]['attachments'];
                }

                unset($item['copy_history']);
            }

            if (isset($item['attachments'])) {
                $item['attachments'] = array_map(function ($attachment) {
                    if (
                        $attachment['type'] === 'link'
                        && count($attachment['link']['photo'] ?? [])
                    ) {
                        $attachment['type'] = 'photo';
                        $attachment['photo'] = $attachment['link']['photo'];

                        unset($attachment['link']);
                    }

                    return $attachment;
                }, $item['attachments']);

                if (
                    ($item['attachments'][0]['type'] ?? '') === 'link'
                    && count($item['attachments'][0]['link']['photo'] ?? [])
                ) {
                    $item['attachments'][] = [
                        'type' => 'photo',
                        'photo' => $item['attachments'][0]['link']['photo'],
                    ];
                }
            }

            return $item;
        }, $this->items);
    }

    protected function filterItems()
    {
        $this->items = array_filter($this->items, function ($item) {
            if (strlen(trim($item['text']))) {
                return true;
            }

            if (!isset($item['attachments'])) {
                return false;
            }

            return count(
                array_filter(
                    $item['attachments'],
                    fn ($attachment) => in_array($attachment['type'], ['video', 'photo'])
                )
            );
        });
    }

    protected function setGroupInfo(array $result)
    {
        if ($result['response']['groups']) {
            $this->groupInfo = reset($result['response']['groups']);
        }
    }

    public function getGroupInfo(): array
    {
        return $this->groupInfo;
    }
}
