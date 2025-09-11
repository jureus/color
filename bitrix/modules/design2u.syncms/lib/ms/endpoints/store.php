<?php

namespace Design2u\Syncms\MS\Endpoints;

use Design2u\Syncms\MS\EntityBehavior;
use Design2u\Syncms\MS\HttpClient;
use Design2u\Syncms\MS\RepeatRequest;

class Store extends HttpClient
{
    use RepeatRequest, EntityBehavior;

    const CODE_ENTITY = 'store';
    const ENDPOINT_PART_URL = "/entity/store";
}