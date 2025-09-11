<?php

namespace Design2u\Syncms\MS\Endpoints;

use Design2u\Syncms\MS\AttributesBehavior;
use Design2u\Syncms\MS\DocumentBehavior;
use Design2u\Syncms\MS\EntityBehavior;
use Design2u\Syncms\MS\HttpClient;
use Design2u\Syncms\MS\RepeatRequest;

class CustomerOrder extends HttpClient
{
    use RepeatRequest;
    use EntityBehavior;
    use AttributesBehavior;
    use DocumentBehavior;

    const CODE_ENTITY = 'customerorder';
    const ENDPOINT_PART_URL = "/entity/customerorder";
    const ENDPOINT_METADATA_PART_URL = '/entity/customerorder/metadata/attributes';

    public function getOrdersByExtCodes(array $listExtCodes)
    {
        return $this
            ->setFilter([
                'externalCode' => $listExtCodes
            ])
            ->jsonGet()
            ->getResponse();
    }
}
