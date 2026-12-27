<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\Carousel\Api\EngineInterface;
use Hryvinskyi\ContentSliderApi\Api\Data\SettingCodeInterface;
use Hryvinskyi\ContentSliderApi\Api\Data\SliderInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingValuesInterface;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * The settings of a type for one slider: as a form shows them, and as a page uses them
 *
 * @api
 */
interface TypeSettingsInterface
{
    /**
     * A fact settings may ask about: whether the items of the slider's source have a price
     */
    public const FACT_PRICED = 'priced';

    /**
     * Describe the settings of a type as a form shows them
     *
     * What the engine cannot do stays in its place and says so with `SettingInterface::getUnavailable()`.
     *
     * @param string $typeCode
     * @param int $storeId
     * @param string $engine the value of the setting `engine`
     * @return list<SettingInterface>
     * @throws NoSuchEntityException when the type is not installed
     */
    public function describe(
        string $typeCode,
        int $storeId,
        string $engine = SettingCodeInterface::ENGINE_SHOP
    ): array;

    /**
     * Get what the conditions of settings may ask about beside other settings
     *
     * @param string $sourceCode the source the slider takes its items from
     * @return array<string,bool>
     */
    public function getFacts(string $sourceCode): array;

    /**
     * Read the settings a slider keeps for its type
     *
     * Those in `SettingCodeInterface::OF_THE_SLIDER` are not among them. An engine that is not installed any more is
     * read as that of the shop.
     *
     * @param SliderInterface $slider
     * @param int $storeId
     * @return SettingValuesInterface
     * @throws NoSuchEntityException when the type is not installed
     */
    public function read(SliderInterface $slider, int $storeId): SettingValuesInterface;

    /**
     * Get the engine that moves a slider in a store view
     *
     * @param SliderInterface $slider
     * @param int $storeId
     * @return EngineInterface
     * @throws NoSuchEntityException when the type is not installed
     */
    public function getEngine(SliderInterface $slider, int $storeId): EngineInterface;
}
