<?php

/*
 * This file is part of the overtrue/wechat.
 *
 * (c) overtrue <i@overtrue.me>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

use EasyWeChat\Factory;
use EasyWeChat\Kernel\Support\ArrayAccessible;
use EasyWeChat\Kernel\Support\Collection;
use EasyWeChat\Kernel\Support\XML;
use Overtrue\Socialite\AccessToken;
use Overtrue\Socialite\Config;
use Overtrue\Socialite\User;

require dirname(__DIR__).'/vendor/autoload.php';

error_reporting(E_ALL);

set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

$classMap = require dirname(__DIR__).'/vendor/composer/autoload_classmap.php';
$loadedClasses = 0;

foreach (array_keys($classMap) as $class) {
    if (strpos($class, 'EasyWeChat\\') !== 0 && strpos($class, 'Overtrue\\Socialite\\') !== 0) {
        continue;
    }

    ++$loadedClasses;
    class_exists($class) || interface_exists($class) || trait_exists($class);
}

$collection = new Collection(['name' => 'tester']);
$restoredCollection = unserialize(serialize($collection));

if (!$restoredCollection instanceof Collection || 'tester' !== $restoredCollection['name']) {
    throw new RuntimeException('Collection serialization compatibility check failed');
}

$accessible = new ArrayAccessible(['name' => 'tester']);
$accessible['age'] = 18;

if ('tester' !== $accessible['name'] || 18 !== $accessible['age']) {
    throw new RuntimeException('ArrayAccessible compatibility check failed');
}

if (['name' => 'tester'] !== XML::parse('<xml><name><![CDATA[tester]]></name></xml>')) {
    throw new RuntimeException('XML compatibility check failed');
}

$socialiteConfig = new Config(['client_id' => 'app-id']);
$socialiteUser = unserialize(serialize(new User(['id' => 'openid'])));
$socialiteToken = new AccessToken(['access_token' => 'token']);

if ('app-id' !== $socialiteConfig['client_id'] || 'openid' !== $socialiteUser['id'] || '"token"' !== json_encode($socialiteToken)) {
    throw new RuntimeException('Socialite compatibility check failed');
}

$miniProgram = Factory::miniProgram(['app_id' => 'wx-test', 'secret' => 'secret']);
foreach (['auth', 'app_code', 'subscribe_message', 'encryptor'] as $service) {
    $miniProgram->{$service};
}

$officialAccount = Factory::officialAccount([
    'app_id' => 'wx-test',
    'secret' => 'secret',
    'token' => 'token',
    'aes_key' => str_repeat('a', 43),
]);
foreach (['server', 'oauth', 'jssdk', 'qrcode', 'template_message', 'user'] as $service) {
    $officialAccount->{$service};
}

$openPlatform = Factory::openPlatform([
    'app_id' => 'wx-test',
    'secret' => 'secret',
    'token' => 'token',
    'aes_key' => str_repeat('a', 43),
]);
foreach (['server', 'code_template'] as $service) {
    $openPlatform->{$service};
}

$payment = Factory::payment([
    'app_id' => 'wx-test',
    'mch_id' => '10000000',
    'key' => str_repeat('a', 32),
    'cert_path' => __FILE__,
    'key_path' => __FILE__,
]);
foreach (['order', 'refund', 'transfer', 'jssdk'] as $service) {
    $payment->{$service};
}

restore_error_handler();

echo 'loaded_classes='.$loadedClasses.PHP_EOL;
echo 'php83_compatibility=OK'.PHP_EOL;
