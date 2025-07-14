<?php
/**
 * 115开放平台 PHP SDK 单元测试
 * Unit tests for 115 Open Platform PHP SDK
 */
use PHPUnit\Framework\TestCase;
use Open115\Client;

class ClientTest extends TestCase
{
    public function testConstruct()
    {
        $client = new Client('test_id');
        $this->assertInstanceOf(Client::class, $client);
    }
}
