<?php

namespace Design2u\Syncms\MS\Endpoints;

use Design2u\Syncms\MS\EntityBehavior;
use Design2u\Syncms\MS\HttpClient,
    Design2u\Syncms\MS\RepeatRequest;

class Uom extends HttpClient
{
    use RepeatRequest;
    use EntityBehavior;

    const CODE_ENTITY = 'uom';
    const ENDPOINT_PART_URL = "/entity/uom";
}