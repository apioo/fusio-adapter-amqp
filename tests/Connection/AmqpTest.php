<?php
/*
 * Fusio - Self-Hosted API Management for Builders.
 * For the current version and information visit <https://www.fusio-project.org/>
 *
 * Copyright (c) Christoph Kappestein <christoph.kappestein@gmail.com>
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *     http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

namespace Fusio\Adapter\Amqp\Tests\Connection;

use Fusio\Adapter\Amqp\Connection\Amqp;
use Fusio\Adapter\Amqp\Tests\AmqpTestCase;
use Fusio\Engine\Parameters;
use PhpAmqpLib\Connection\AMQPStreamConnection;

/**
 * AmqpTest
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://www.fusio-project.org/
 */
class AmqpTest extends AmqpTestCase
{
    public function testGetConnection(): void
    {
        /** @var Amqp $connectionFactory */
        $connectionFactory = $this->getConnectionFactory()->factory(Amqp::class);

        $config = new Parameters([
            'host'     => '127.0.0.1',
            'port'     => 5672,
            'user'     => 'guest',
            'password' => 'guest',
            'vhost'    => '/'
        ]);

        $connection = $connectionFactory->getConnection($config);

        $this->assertInstanceOf(AMQPStreamConnection::class, $connection);
    }


    public function testPing(): void
    {
        /** @var Amqp $connectionFactory */
        $connectionFactory = $this->getConnectionFactory()->factory(Amqp::class);

        $config = new Parameters([
            'host'     => '127.0.0.1',
            'port'     => 5672,
            'user'     => 'guest',
            'password' => 'guest',
            'vhost'    => '/'
        ]);

        $connection = $connectionFactory->getConnection($config);

        $this->assertTrue($connectionFactory->ping($connection));
    }
}
