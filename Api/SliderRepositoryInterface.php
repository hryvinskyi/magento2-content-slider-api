<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\ContentSliderApi\Api\Data\SliderInterface;
use Hryvinskyi\ContentSliderApi\Api\Exception\InvalidDocumentException;
use Hryvinskyi\ContentSliderApi\Api\Exception\SliderChangedException;
use Hryvinskyi\ContentSliderApi\Api\Exception\SliderRefusedException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Reads and saves a whole slider
 *
 * @api
 */
interface SliderRepositoryInterface
{
    /**
     * Get a slider
     *
     * @param int $sliderId
     * @return SliderInterface
     * @throws NoSuchEntityException
     */
    public function get(int $sliderId): SliderInterface;

    /**
     * Get a slider by its code
     *
     * @param string $code
     * @return SliderInterface
     * @throws NoSuchEntityException
     */
    public function getByCode(string $code): SliderInterface;

    /**
     * Save a slider with its items, texts, places and the orders of places it asks for, all of it or nothing
     *
     * The code of a new slider is made from its name. Scripts, event handlers and frames are taken out of the texts.
     * When the person who is signed in may not edit CMS pages, all markup is, but only out of texts the slider does
     * not have yet. What is said for a store view or a customer group that is not there any more is left out.
     *
     * @param SliderInterface $slider with the revision it was opened at
     * @param string $person who saves it
     * @return SliderInterface as the shop has it now
     * @throws NoSuchEntityException when the slider was deleted meanwhile
     * @throws SliderChangedException when somebody changed it, or the order of a place, meanwhile
     * @throws SliderRefusedException when it breaks a rule, with every problem
     * @throws InvalidDocumentException when the wanted order of a place is not one of the sliders that stand there
     */
    public function save(SliderInterface $slider, string $person): SliderInterface;
}
