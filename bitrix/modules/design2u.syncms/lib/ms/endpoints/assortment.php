<?php

namespace Design2u\Syncms\MS\Endpoints;

use Design2u\Syncms\MS\AsyncBehavior;
use Design2u\Syncms\MS\HttpClient;
use Design2u\Syncms\MS\RepeatRequest;

class Assortment extends HttpClient
{
    use RepeatRequest, AsyncBehavior;

    const ENDPOINT_PART_URL = '/entity/assortment';
    const CODE_ENTITY = 'assortment';
}