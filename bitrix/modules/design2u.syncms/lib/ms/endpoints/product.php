<?php

namespace Design2u\Syncms\MS\Endpoints;

use Design2u\Syncms\MS\AttributesBehavior;
use Design2u\Syncms\MS\EntityBehavior;
use Design2u\Syncms\MS\HttpClient;
use Design2u\Syncms\MS\RepeatRequest;
use Design2u\Syncms\MS\WorkingWithFiles;

class Product extends HttpClient
{
    use RepeatRequest, EntityBehavior, AttributesBehavior, WorkingWithFiles;

    const CODE_ENTITY = 'product';
    const ENDPOINT_PART_URL = "/entity/product";
    const ENDPOINT_METADATA_PART_URL = '/entity/product/metadata/attributes';
}