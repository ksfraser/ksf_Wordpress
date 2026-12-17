<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Tests\Unit\XmlRpc;

use ksfraser\MockWordPress\TestCase;
use ksfraser\Wordpress\XmlRpc\ArrayXmlRpcClient;
use ksfraser\Wordpress\XmlRpc\WordPressPostGateway;

final class WordPressPostGatewayTest extends TestCase
{
    public function testCreatePostDelegatesToXmlRpcClient(): void
    {
        $client = new ArrayXmlRpcClient(123);
        $gateway = new WordPressPostGateway($client, 'u', 'p');

        $id = $gateway->createPost(array('title' => 'Hello', 'description' => 'Body'), false);

        $this->assertSame(123, $id);
        $this->assertSame('metaWeblog.newPost', $client->calls[0]['method']);
        $this->assertSame('u', $client->calls[0]['params'][1]);
        $this->assertSame(0, $client->calls[0]['params'][4]);
    }

    public function testGetCategoriesNormalizesResponse(): void
    {
        $client = new ArrayXmlRpcClient(array(array('categoryName' => 'Books')));
        $gateway = new WordPressPostGateway($client, 'u', 'p');

        $cats = $gateway->getCategories();

        $this->assertCount(1, $cats);
        $this->assertSame('wp.getCategories', $client->calls[0]['method']);
    }
}
