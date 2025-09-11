<?php

namespace Design2u\Syncms\MS\Endpoints;

use Design2u\Syncms\MS\AttributesBehavior;
use Design2u\Syncms\MS\DocumentBehavior;
use Design2u\Syncms\MS\EntityBehavior;
use Design2u\Syncms\MS\HttpClient;
use Design2u\Syncms\MS\RepeatRequest;

class PurchaseOrder extends HttpClient
{
    use RepeatRequest;
    use EntityBehavior;
    use AttributesBehavior;
    use DocumentBehavior;

    const ENDPOINT_PART_URL = '/entity/purchaseorder';
    const CODE_ENTITY = 'purchaseorder';
}