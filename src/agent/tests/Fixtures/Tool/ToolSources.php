<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\AI\Agent\Tests\Fixtures\Tool;

use Symfony\AI\Agent\Toolbox\Attribute\AsTool;
use Symfony\AI\Agent\Toolbox\Source\Source;
use Symfony\AI\Agent\Toolbox\Source\SourcedResult;

#[AsTool('tool_sources', 'Tool that records some sources')]
final class ToolSources
{
    /**
     * @param string $query Search query
     *
     * @return SourcedResult<string>
     */
    public function __invoke(string $query): SourcedResult
    {
        $foundContent = 'Content of that relevant article.';

        return new SourcedResult($foundContent, [
            new Source('Relevant Article', 'https://example.com/relevant-article', $foundContent),
        ]);
    }
}
