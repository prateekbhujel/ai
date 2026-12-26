<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\AI\Agent\Tests\Toolbox\Source;

use PHPUnit\Framework\TestCase;
use Symfony\AI\Agent\Toolbox\Source\Source;
use Symfony\AI\Agent\Toolbox\Source\SourceCollection;
use Symfony\AI\Agent\Toolbox\Source\SourcedResult;

final class SourcedResultTest extends TestCase
{
    public function testWrapsResultWithDefaultEmptySources()
    {
        $result = new SourcedResult('answer');

        $this->assertSame('answer', $result->getResult());
        $this->assertCount(0, $result->getSources());
    }

    public function testWrapsResultWithArrayOfSources()
    {
        $source1 = new Source('First', 'https://example.com/1', 'First content');
        $source2 = new Source('Second', 'https://example.com/2', 'Second content');

        $result = new SourcedResult(['ok' => true], ['a' => $source1, 'b' => $source2]);

        $this->assertSame(['ok' => true], $result->getResult());
        $this->assertSame([$source1, $source2], $result->getSources()->all());
    }

    public function testWrapsResultWithSourceCollection()
    {
        $collection = new SourceCollection([
            new Source('Article', 'https://example.com/article', 'Body'),
        ]);

        $result = new SourcedResult('summary', $collection);

        $this->assertSame('summary', $result->getResult());
        $this->assertSame($collection, $result->getSources());
    }
}
