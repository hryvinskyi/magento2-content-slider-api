<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Exception;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Phrase;

/**
 * A text that is not the document of a slider
 *
 * It is a fault of the program that wrote it, not of the person: a value a person can put right is a problem of a save.
 *
 * @api
 */
class InvalidDocumentException extends LocalizedException
{
    /**
     * @param Phrase $phrase
     * @param string $member where the document cannot be read, such as `items.2.from`; '' for all of it
     * @param \Exception|null $cause
     */
    public function __construct(Phrase $phrase, private readonly string $member = '', ?\Exception $cause = null)
    {
        parent::__construct($phrase, $cause);
    }

    /**
     * Get where the document cannot be read
     *
     * @return string
     */
    public function getMember(): string
    {
        return $this->member;
    }
}
