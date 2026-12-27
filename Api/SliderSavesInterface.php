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
use Hryvinskyi\ContentSliderApi\Api\Exception\SaveRunningException;
use Hryvinskyi\ContentSliderApi\Api\Exception\SliderChangedException;
use Hryvinskyi\ContentSliderApi\Api\Exception\SliderRefusedException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Saves a slider once under the id of a request, however often the request arrives
 *
 * The id is kept together with what the save wrote, both or neither. So whoever lost the answer of a save can ask
 * whether it was done, and one that was not done can be sent again under the same id.
 *
 * @api
 */
interface SliderSavesInterface
{
    /**
     * Save a slider as the repository does, to the end also when the one who asked has gone
     *
     * @param string $requestId made at random by who asks, for this save alone
     * @param SliderInterface $slider with the revision it was opened at
     * @param string $person who saves it
     * @return SliderInterface as the shop has it now; nothing is written when the id was saved under before
     * @throws SaveRunningException when a save under the id is at work
     * @throws NoSuchEntityException when the slider was deleted meanwhile
     * @throws SliderChangedException when somebody changed it, or the order of a place, meanwhile
     * @throws SliderRefusedException when it breaks a rule, with every problem
     * @throws InvalidDocumentException when the wanted order of a place is not one of the sliders that stand there
     */
    public function save(string $requestId, SliderInterface $slider, string $person): SliderInterface;

    /**
     * Get the slider that was saved under an id
     *
     * @param string $requestId
     * @return int|null its id; null when nothing was saved, whether the save was refused, broken off or never arrived
     * @throws SaveRunningException when the save is at work
     */
    public function findSaved(string $requestId): ?int;
}
