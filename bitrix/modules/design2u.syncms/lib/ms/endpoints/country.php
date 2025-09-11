<?php

namespace Design2u\Syncms\MS\Endpoints;

use Design2u\Syncms\MS\EntityBehavior;
use Design2u\Syncms\MS\HttpClient;
use Design2u\Syncms\MS\RepeatRequest;

class Country extends HttpClient
{
    use RepeatRequest, EntityBehavior;

    const CODE_ENTITY = 'country';
    const ENDPOINT_PART_URL = "/entity/country";
}