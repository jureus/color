<?php

namespace Design2u\Syncms\MS\Endpoints;

use Design2u\Syncms\MS\AttributesBehavior;
use Design2u\Syncms\MS\EntityBehavior;
use Design2u\Syncms\MS\RepeatRequest;
use Design2u\Syncms\MS\HttpClient;

class Counterparty extends HttpClient
{
    use RepeatRequest;
    use EntityBehavior;
    use AttributesBehavior;

    const CODE_ENTITY = 'counterparty';
    const ENDPOINT_PART_URL = "/entity/counterparty";
    const ENDPOINT_METADATA_PART_URL = '/entity/counterparty/metadata/attributes';
}