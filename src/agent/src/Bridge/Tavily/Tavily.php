<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\AI\Agent\Bridge\Tavily;

use Symfony\AI\Agent\Toolbox\Attribute\AsTool;
use Symfony\AI\Agent\Toolbox\Source\Source;
use Symfony\AI\Agent\Toolbox\Source\SourcedResult;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Tool integration of tavily.com.
 *
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
#[AsTool('tavily_search', description: 'search for information on the internet', method: 'search')]
#[AsTool('tavily_extract', description: 'fetch content from websites', method: 'extract')]
final class Tavily
{
    /**
     * @param array<string, string|string[]|int|bool> $options
     */
    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly string $apiKey,
        private readonly array $options = ['include_images' => false],
    ) {
    }

    /**
     * @param string $query The search query to use
     *
     * @return SourcedResult<string>
     */
    public function search(string $query): SourcedResult
    {
        $result = $this->httpClient->request('POST', 'https://api.tavily.com/search', [
            'json' => array_merge($this->options, [
                'query' => $query,
                'api_key' => $this->apiKey,
            ]),
        ]);

        $data = $result->toArray();

        $sources = [];
        foreach ($data['results'] ?? [] as $item) {
            $sources[] = new Source($item['title'] ?? '', $item['url'] ?? '', $item['raw_content'] ?? '');
        }

        return new SourcedResult($result->getContent(), $sources);
    }

    /**
     * @param string[] $urls URLs to fetch information from
     *
     * @return SourcedResult<string>
     */
    public function extract(array $urls): SourcedResult
    {
        $result = $this->httpClient->request('POST', 'https://api.tavily.com/extract', [
            'json' => [
                'urls' => $urls,
                'api_key' => $this->apiKey,
            ],
        ]);

        $data = $result->toArray();

        $sources = [];
        foreach ($data['results'] ?? [] as $item) {
            $sources[] = new Source($item['title'] ?? '', $item['url'] ?? '', $item['raw_content'] ?? '');
        }

        return new SourcedResult($result->getContent(), $sources);
    }
}
