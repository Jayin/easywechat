<?php

/*
 * This file is part of the overtrue/wechat.
 *
 * (c) overtrue <i@overtrue.me>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace EasyWeChat\Tests;

use EasyWeChat\Kernel\AccessToken;
use EasyWeChat\Kernel\ServiceContainer;
use PHPUnit\Framework\TestCase as BaseTestCase;

/**
 * class TestCase.
 */
class TestCase extends BaseTestCase
{
    /**
     * Assert that an array contains the expected subset
     *
     * @param array  $subset
     * @param array  $array
     * @param string $message
     */
    public function assertArraySubsetCompat(array $subset, array $array, $message = '')
    {
        foreach ($subset as $key => $value) {
            $this->assertArrayHasKey($key, $array, $message);

            if (is_array($value)) {
                $this->assertIsArray($array[$key], $message);
                $this->assertArraySubsetCompat($value, $array[$key], $message);
            } else {
                $this->assertEquals($value, $array[$key], $message);
            }
        }
    }

    /**
     * Assert that a value has the expected internal type
     *
     * @param string $type
     * @param mixed  $actual
     * @param string $message
     */
    public function assertInternalTypeCompat($type, $actual, $message = '')
    {
        $this->assertSame($type, gettype($actual), $message);
    }

    /**
     * Create API Client mock object.
     *
     * @param string       $name
     * @param array|string $methods
     *
     * @return \Mockery\Mock
     */
    public function mockApiClient($name, $methods = [], ServiceContainer $app = null)
    {
        $methods = implode(',', array_merge([
            'httpGet', 'httpPost', 'httpPostJson', 'httpUpload',
            'request', 'requestRaw', 'requestArray', 'registerMiddlewares',
        ], (array) $methods));

        $client = \Mockery::mock(
            $name."[{$methods}]",
            [
                $app ?? \Mockery::mock(ServiceContainer::class),
                \Mockery::mock(AccessToken::class), ]
        )->shouldAllowMockingProtectedMethods();
        $client->allows()->registerHttpMiddlewares()->andReturnNull();

        return $client;
    }

    /**
     * Tear down the test case.
     */
    public function tearDown(): void
    {
        $this->finish();
        parent::tearDown();
        if ($container = \Mockery::getContainer()) {
            $this->addToAssertionCount($container->Mockery_getExpectationCount());
        }
        \Mockery::close();
    }

    /**
     * Run extra tear down code.
     */
    protected function finish()
    {
        // call more tear down methods
    }
}
