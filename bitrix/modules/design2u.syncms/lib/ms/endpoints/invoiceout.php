<?php

namespace Design2u\Syncms\MS\Endpoints;

use Design2u\Syncms\MS\DocumentBehavior;
use Design2u\Syncms\MS\EntityBehavior;
use Design2u\Syncms\MS\HasPrintTemplates;
use Design2u\Syncms\MS\HttpClient;
use Design2u\Syncms\MS\RepeatRequest;

class InvoiceOut extends HttpClient
{
    use RepeatRequest, DocumentBehavior, EntityBehavior, HasPrintTemplates;

    const ENDPOINT_PART_URL = '/entity/invoiceout';
    const CODE_ENTITY = 'invoiceout';
}