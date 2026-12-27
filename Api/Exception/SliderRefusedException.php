<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Exception;

use Hryvinskyi\ContentSliderApi\Api\Data\ProblemInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Phrase;

/**
 * A slider breaks rules and was not saved; the message counts what is wrong
 *
 * @api
 */
class SliderRefusedException extends LocalizedException
{
    /**
     * @param Phrase $phrase
     * @param list<ProblemInterface> $problems
     */
    public function __construct(Phrase $phrase, private readonly array $problems)
    {
        parent::__construct($phrase);
    }

    /**
     * Get everything that is wrong
     *
     * @return list<ProblemInterface>
     */
    public function getProblems(): array
    {
        return $this->problems;
    }
}
