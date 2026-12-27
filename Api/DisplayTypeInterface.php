<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\Carousel\Api\EngineInterface;
use Hryvinskyi\ContentSliderApi\Api\Data\ItemLayout;
use Hryvinskyi\ContentSliderApi\Api\Data\SettingCodeInterface;
use Hryvinskyi\UiFormElements\Api\Settings\Screen;
use Hryvinskyi\UiFormElements\Api\Settings\SettingInterface;

/**
 * A way to show items
 *
 * An extension point: a module adds a type as an item of the `types` argument of
 * `Hryvinskyi\ContentSlider\Model\Type\DisplayTypePool` in its global di.xml, under the type's code. A type describes
 * its settings and what it needs; it does not know where items come from, and draws nothing itself.
 *
 * @api
 */
interface DisplayTypeInterface
{
    /**
     * Get the code a slider names the type by
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the name a person reads, translated
     *
     * @return string
     */
    public function getLabel(): string;

    /**
     * Get the line that says what the type is for, translated
     *
     * @return string
     */
    public function getDescription(): string;

    /**
     * Get the name of the small drawing of the type
     *
     * @return string
     */
    public function getIcon(): string;

    /**
     * Get the place among the types a person chooses from; the least comes first
     *
     * @return int
     */
    public function getSortOrder(): int;

    /**
     * Get the tabs its settings stand in, in their order
     *
     * @return array<string,string> the name of each, translated, by the group its settings name
     */
    public function getTabs(): array;

    /**
     * Get its settings with their defaults, in the order of the tabs and of a tab
     *
     * Those named in `SettingCodeInterface::OF_THE_SLIDER` stand among them, since a tab shows them. A condition may
     * ask about other settings and about the facts of `TypeSettingsInterface::getFacts()`.
     *
     * @param int $storeId the store view whose settings of the shop the defaults follow
     * @return list<SettingInterface>
     */
    public function getSettings(int $storeId): array;

    /**
     * Get what settings need from the engine that moves the slider
     *
     * @return array<string,EngineInterface::FEATURE_*> the feature by the code of the setting
     */
    public function getEngineNeeds(): array;

    /**
     * Get the screens the type has values of its own for, from the widest; pictures are cut for each
     *
     * @return non-empty-list<Screen>
     */
    public function getScreens(): array;

    /**
     * Get how the items stand
     *
     * @return ItemLayout
     */
    public function getLayout(): ItemLayout;
}
