<?php

namespace Design2u\Syncms\MS\Endpoints;

use Design2u\Syncms\MS\EntityBehavior;
use Design2u\Syncms\MS\HttpClient;
use Design2u\Syncms\MS\RepeatRequest;

class Webhook extends HttpClient
{
    use RepeatRequest, EntityBehavior;

    const CODE_ENTITY = 'webhook';
    const ENDPOINT_PART_URL = "/entity/webhook";
}