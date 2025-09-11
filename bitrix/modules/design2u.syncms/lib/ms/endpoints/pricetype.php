<?php

namespace Design2u\Syncms\MS\Endpoints;

use Design2u\Syncms\MS\EntityBehavior;
use Design2u\Syncms\MS\HttpClient,
    Design2u\Syncms\MS\RepeatRequest;

class PriceType extends HttpClient
{
    use RepeatRequest;
    use EntityBehavior;

    const CODE_ENTITY = 'pricetype';
    const ENDPOINT_PART_URL = "/context/companysettings/pricetype";
}