<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\AI\Agent\Toolbox\Tool;

use Symfony\AI\Agent\AgentInterface;
use Symfony\AI\Agent\Toolbox\Source\Source;
use Symfony\AI\Agent\Toolbox\Source\SourceCollection;
use Symfony\AI\Agent\Toolbox\Source\SourcedResult;
use Symfony\AI\Platform\Result\MultiPartResult;
use Symfony\AI\Platform\Result\TextResult;

/**
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
final class Subagent
{
    public function __construct(
        private readonly AgentInterface $agent,
    ) {
    }

    /**
     * @param string $message the message to pass to the subagent
     *
     * @return SourcedResult<string>
     */
    public function __invoke(string $message): SourcedResult
    {
        $result = $this->agent->call($message)->getResult();

        \assert($result instanceof TextResult || $result instanceof MultiPartResult);

        $rawSources = $result->getMetadata()->get('sources', []);
        if ($rawSources instanceof SourceCollection) {
            $sources = $rawSources;
        } else {
            $sources = new SourceCollection();
            foreach ($rawSources as $source) {
                \assert($source instanceof Source);
                $sources->add($source);
            }
        }

        return new SourcedResult(
            $result instanceof MultiPartResult ? $result->asText() : $result->getContent(),
            $sources,
        );
    }
}
