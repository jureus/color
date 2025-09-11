<?php

namespace Design2u\Syncms\MS\Endpoints;

use Design2u\Syncms\MS\AttributesBehavior;
use Design2u\Syncms\MS\EntityBehavior;
use Design2u\Syncms\MS\HttpClient;
use Design2u\Syncms\MS\RepeatRequest;
use Design2u\Syncms\MS\WorkingWithFiles;

class Bundle extends HttpClient
{
    use RepeatRequest, EntityBehavior, AttributesBehavior, WorkingWithFiles;

    const CODE_ENTITY = 'bundle';
    const ENDPOINT_PART_URL = "/entity/bundle";
    const ENDPOINT_METADATA_PART_URL = '/entity/bundle/metadata/attributes';
}