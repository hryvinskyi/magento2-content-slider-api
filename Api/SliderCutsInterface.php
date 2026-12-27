<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\ContentSliderApi\Api\Data\SliderInterface;

/**
 * Cuts the pictures of a slider that was just saved, so its first visitor is not sent the originals
 *
 * @api
 */
interface SliderCutsInterface
{
    /**
     * Cut the pictures of the items a person made, as far as a short time reaches; the job makes the rest
     *
     * It is called with the slider as the save returned it, and only after the transaction of the save is over: cuts
     * are written files, which no rollback takes back. It never fails: the slider is saved by then.
     *
     * @param SliderInterface $slider
     * @return void
     */
    public function cut(SliderInterface $slider): void;
}
