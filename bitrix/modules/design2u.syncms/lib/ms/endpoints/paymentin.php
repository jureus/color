<?php

namespace Design2u\Syncms\MS\Endpoints;

use Design2u\Syncms\MS\AttributesBehavior;
use Design2u\Syncms\MS\DocumentBehavior;
use Design2u\Syncms\MS\EntityBehavior;
use Design2u\Syncms\MS\HttpClient;
use Design2u\Syncms\MS\RepeatRequest;

class PaymentIn extends HttpClient
{
    use RepeatRequest, EntityBehavior, AttributesBehavior, DocumentBehavior;

    const CODE_ENTITY = 'paymentin';
    const ENDPOINT_PART_URL = "/entity/paymentin";
}