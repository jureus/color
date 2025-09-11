<?php

namespace Design2u\Syncms\Tests;

abstract class AbstractTestObserver
{
    const CODE_TEST = 'abstract';
    protected $message;

    public function update(\SplSubject $subject)
    {
        /** @var TestsHub $subject */
        if ($subject->getCodeTest() == static::CODE_TEST) {
            return $this->executeTest();
        }

        return false;
    }

    public function sendResult($status, $textResult)
    {
        return [
            'codeTest' => static::CODE_TEST,
            'status' => $status,
            'resultText' => $textResult,
            'testTitle' => $this->getTitleTest(),
            'testMoreInfo' => $this->getMoreInfoTest()
        ];
    }
}