<?php

namespace Design2u\Syncms\Tests;

interface Tester
{
    public function executeTest();
    public function successAction();
    public function sendResult(string $status, string $textResult);
    public function errorAction();
    public function warningAction();
    public function getTitleTest();
    public function getMoreInfoTest();
}