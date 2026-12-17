<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\XmlRpc;

final class WordPressPostGateway
{
    /** @var XmlRpcClient */
    private $client;
    /** @var string */
    private $username;
    /** @var string */
    private $password;

    public function __construct(XmlRpcClient $client, string $username, string $password)
    {
        $this->client = $client;
        $this->username = $username;
        $this->password = $password;
    }

    /**
     * @param array<string,mixed> $content
     * @return mixed
     */
    public function createPost(array $content, bool $publish = true)
    {
        $this->client->query('metaWeblog.newPost', '', $this->username, $this->password, $content, $publish ? 1 : 0);
        return $this->client->getResponse();
    }

    /**
     * @return array<int, array<string,mixed>>
     */
    public function getCategories(): array
    {
        $this->client->query('wp.getCategories', 0, $this->username, $this->password);
        $response = $this->client->getResponse();
        return is_array($response) ? $response : array();
    }

    /**
     * @return mixed
     */
    public function createCategory(string $name, string $slug = '', string $description = '')
    {
        $this->client->query('wp.newCategory', '', $this->username, $this->password, array(
            'name' => $name,
            'slug' => $slug,
            'parent_id' => 0,
            'description' => $description,
        ));
        return $this->client->getResponse();
    }
}
