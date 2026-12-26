<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\AI\Agent\Toolbox\Source;

/**
 * Wraps a tool return value together with the sources used to produce it.
 *
 * @template-covariant T
 *
 * @author Pratik Bhujel <prateekbhujelpb@gmail.com>
 */
final class SourcedResult implements HasSourcesInterface
{
    private readonly SourceCollection $sources;

    /**
     * @param T                              $result
     * @param SourceCollection|array<Source> $sources
     */
    public function __construct(
        private readonly mixed $result,
        SourceCollection|array $sources = [],
    ) {
        $this->sources = $sources instanceof SourceCollection ? $sources : new SourceCollection(array_values($sources));
    }

    /**
     * @return T
     */
    public function getResult(): mixed
    {
        return $this->result;
    }

    public function getSources(): SourceCollection
    {
        return $this->sources;
    }
}
