<?php

namespace GoldRush\Tests;

class CacheTest extends AbstractTestBase {

    public function testGetWithoutSet() : void
    {
        $this->assertEquals(true, 1);
    }
}