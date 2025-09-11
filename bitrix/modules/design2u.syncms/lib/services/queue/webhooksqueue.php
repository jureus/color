<?php

namespace Design2u\Syncms\Services\Queue;

class WebhooksQueue extends QueueManager
{
    public function addNewWebhookToQueue(string $href, string $entity, string $action, string $requestID): self
    {
        $this->addNewRowByFields([
            'PROCESS' => "webhooks",
            "HREF" => $href,
            "ACTION" => $action,
            "ENTITY" => $entity,
            "REQUEST_ID" => $requestID
        ]);

        return $this;
    }

    public function getListByCount(int $count): array
    {
        return $this->getMessagesByFilter($count, [
            "PROCESS" => "webhooks"
        ]);
    }

    public function dropWebhookByAllParams($href, $entity, $action)
    {
        $this->dropOneRowByFilter([
            "PROCESS" => "webhooks",
            "HREF" => $href,
            "ENTITY" => $entity,
            "ACTION" => $action
        ]);
    }

    public function dropWebhookRowByID(int $idRow)
    {
        $this->dropRowsByIDs([$idRow]);
    }

    public function addNewUniqWebhookToQueue(
        string $href,
        string $entity,
        string $action,
        string $requestID
    ): self {
        $message = $this->getOneMessageByFilter([
            'PROCESS' => "webhooks",
            "HREF" => $href,
            "ACTION" => $action,
            "ENTITY" => $entity
        ]);

        $arFieldsToAdd = [
            'PROCESS' => "webhooks",
            "HREF" => $href,
            "ACTION" => $action,
            "ENTITY" => $entity,
            "REQUEST_ID" => $requestID
        ];

        if (!$message) {
            $this->addNewRowByFields($arFieldsToAdd);
        } else {
            $this->updateMessageByFields($message["ID"], $arFieldsToAdd);
        }

        return $this;
    }
}