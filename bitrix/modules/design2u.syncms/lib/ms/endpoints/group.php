<?php

namespace Design2u\Syncms\MS\Endpoints;

use Design2u\Syncms\MS\EntityBehavior;
use Design2u\Syncms\MS\HttpClient;
use Design2u\Syncms\MS\RepeatRequest;

class Group extends HttpClient
{
    use RepeatRequest, EntityBehavior;

    const CODE_ENTITY = 'group';
    const ENDPOINT_PART_URL = "/entity/group";
}