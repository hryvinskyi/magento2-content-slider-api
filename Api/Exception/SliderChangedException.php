<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Exception;

use Hryvinskyi\ContentSliderApi\Api\Data\ChangeInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Phrase;

/**
 * Somebody changed the slider, or the order of a place, after the person had opened it; nothing was saved
 *
 * @api
 */
class SliderChangedException extends LocalizedException
{
    /**
     * @param Phrase $phrase
     * @param ChangeInterface $change
     * @param string|null $place
     */
    public function __construct(
        Phrase $phrase,
        private readonly ChangeInterface $change,
        private readonly ?string $place = null
    ) {
        parent::__construct($phrase);
    }

    /**
     * Get who changed it and when
     *
     * @return ChangeInterface
     */
    public function getChange(): ChangeInterface
    {
        return $this->change;
    }

    /**
     * Get the code of the place whose order was changed
     *
     * @return string|null null when it was the slider itself
     */
    public function getPlace(): ?string
    {
        return $this->place;
    }
}
