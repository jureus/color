<?php

namespace Design2u\Syncms\MS\Endpoints;

use Design2u\Syncms\MS\EntityBehavior;
use Design2u\Syncms\MS\HttpClient;
use Design2u\Syncms\MS\RepeatRequest;

class Organization extends HttpClient
{
    use RepeatRequest;
    use EntityBehavior;

    const CODE_ENTITY = 'organization';
    const ENDPOINT_PART_URL = "/entity/organization";
}