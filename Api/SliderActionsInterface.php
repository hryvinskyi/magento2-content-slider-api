<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\ContentSliderApi\Api\Data\SliderInterface;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * What is done to a slider without opening it
 *
 * @api
 */
interface SliderActionsInterface
{
    /**
     * Make a copy with the same items and settings, switched off and standing nowhere
     *
     * @param int $sliderId
     * @param string $person who does it
     * @return SliderInterface the copy
     * @throws NoSuchEntityException
     */
    public function duplicate(int $sliderId, string $person): SliderInterface;

    /**
     * Switch a slider on or off
     *
     * @param int $sliderId
     * @param bool $isOn
     * @param string $person
     * @return SliderInterface
     * @throws NoSuchEntityException
     */
    public function switch(int $sliderId, bool $isOn, string $person): SliderInterface;

    /**
     * Delete a slider with its items, texts and places; the files it names stay
     *
     * @param int $sliderId
     * @param string $person
     * @return void
     * @throws NoSuchEntityException
     */
    public function delete(int $sliderId, string $person): void;
}
