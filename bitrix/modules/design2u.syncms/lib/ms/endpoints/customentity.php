<?php

namespace Design2u\Syncms\MS\Endpoints;

use Design2u\Syncms\MS\EntityBehavior;
use Design2u\Syncms\MS\HttpClient;
use Design2u\Syncms\MS\RepeatRequest;

class CustomEntity extends HttpClient
{
    use RepeatRequest, EntityBehavior;

    const CODE_ENTITY = 'customentity';
    const ENDPOINT_PART_URL = "/entity/customentity";
}