<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

use Hryvinskyi\Carousel\Api\EngineInterface;
use Hryvinskyi\ContentProvider\Api\Data\ItemListInterface;
use Hryvinskyi\ContentProvider\Api\Data\MappedItemInterface;
use Hryvinskyi\ContentProvider\Api\SourceInterface;
use Hryvinskyi\ContentSliderApi\Api\DisplayTypeInterface;
use Hryvinskyi\UiFormElements\Api\Settings\Screen;
use Hryvinskyi\UiFormElements\Api\Settings\SettingValuesInterface;

/**
 * A slider as it is checked: in one store view, on one day and one screen, with what its source finds
 *
 * @api
 */
interface CheckSubjectInterface
{
    /**
     * Get the slider, which may not be saved yet
     *
     * @return SliderInterface
     */
    public function getSlider(): SliderInterface;

    /**
     * Get the store view
     *
     * @return int
     */
    public function getStoreId(): int;

    /**
     * Get the day
     *
     * @return string `Y-m-d`
     */
    public function getDay(): string;

    /**
     * Get the screen
     *
     * @return Screen
     */
    public function getScreen(): Screen;

    /**
     * Get the type of the slider
     *
     * @return DisplayTypeInterface
     */
    public function getType(): DisplayTypeInterface;

    /**
     * Get the settings of the type
     *
     * @return SettingValuesInterface without those in `SettingCodeInterface::OF_THE_SLIDER`
     */
    public function getSettings(): SettingValuesInterface;

    /**
     * Get what moves the slider
     *
     * @return EngineInterface
     */
    public function getEngine(): EngineInterface;

    /**
     * Get the slider's own items, when it shows those
     *
     * @return array<int,SliderItemInterface> all of them by their numbers, from 1; empty with another source
     */
    public function getOwnItems(): array;

    /**
     * Get the source that finds the items
     *
     * @return SourceInterface|null null for own items, and for a source that is not installed
     */
    public function getSource(): ?SourceInterface;

    /**
     * Get what the source finds
     *
     * @return ItemListInterface|null null without a source
     */
    public function getFound(): ?ItemListInterface;

    /**
     * Get the items the source finds, with their fields filled as the slider says
     *
     * @return list<MappedItemInterface>
     */
    public function getFoundItems(): array;

    /**
     * Get the pictures of the items shown on the day, each as the screen shows it, in the order of the items
     *
     * @return list<string> paths from the media directory
     */
    public function getPictures(): array;
}
