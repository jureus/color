<?php

namespace Design2u\Syncms\MS\Endpoints;

use Design2u\Syncms\MS\EntityBehavior;
use Design2u\Syncms\MS\HttpClient;

class SalesChannel extends HttpClient
{
    use EntityBehavior;

    const ENDPOINT_PART_URL = '/entity/saleschannel';
    const CODE_ENTITY = 'saleschannel';
}