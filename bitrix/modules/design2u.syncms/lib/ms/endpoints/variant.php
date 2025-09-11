<?php

namespace Design2u\Syncms\MS\Endpoints;

use Design2u\Syncms\MS\EntityBehavior;
use Design2u\Syncms\MS\HasMetadata;
use Design2u\Syncms\MS\HttpClient;
use Design2u\Syncms\MS\RepeatRequest;

class Variant extends HttpClient
{
    use RepeatRequest, EntityBehavior, HasMetadata;

    const CODE_ENTITY = 'variant';
    const ENDPOINT_PART_URL = "/entity/variant";
}