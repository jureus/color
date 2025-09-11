<?php

namespace Design2u\Syncms\MS\Endpoints;

use Design2u\Syncms\MS\AsyncBehavior;
use Design2u\Syncms\MS\HttpClient;
use Design2u\Syncms\MS\RepeatRequest;

class Stock extends HttpClient
{
    use RepeatRequest, AsyncBehavior;

    const CODE_ENTITY = 'bystore';
    const ENDPOINT_PART_URL = "/report/stock/bystore";
}