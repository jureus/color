<?php

namespace Design2u\Syncms\Tests;

use SplObserver;

class TestsHub implements \SplSubject
{
    private \SplObjectStorage $observers;
    private $codeTest;

    public function __construct($codeTest)
    {
        $this->observers = new \SplObjectStorage();
        $this->codeTest = $codeTest;
    }

    public function attach(SplObserver $observer): void
    {
        $this->observers->attach($observer);
    }

    public function detach(SplObserver $observer): void
    {
        $this->observers->detach($observer);
    }

    public function notify()
    {
        foreach ($this->observers as $observer) {
            $result = $observer->update($this);

            if ($result && !empty($result)) {
                return $result;
            }
        }

        return false;
    }

    public function runTest()
    {
        return $this->notify();
    }

    public function getCodeTest()
    {
        return $this->codeTest;
    }
}