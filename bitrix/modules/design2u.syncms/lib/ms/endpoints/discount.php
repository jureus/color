<?php

namespace Design2u\Syncms\MS\Endpoints;

use Design2u\Syncms\MS\HttpClient;
use Design2u\Syncms\MS\RepeatRequest;

class Discount extends HttpClient
{
    use RepeatRequest;

    const ENDPOINT_PART_URL = '/entity/discount';
    const CODE_ENTITY = 'discount';
}