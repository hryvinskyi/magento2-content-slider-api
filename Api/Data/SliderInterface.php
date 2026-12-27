<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * A slider: its items or the source they come from, how they are shown, and where, when and for whom
 *
 * It holds what a person gave, also while that cannot be saved yet: a preview draws a slider that is still being
 * written. Whether it can be saved is what `SliderRuleInterface` answers, and `SliderRepositoryInterface::save()` is
 * the one door that asks. A slider never changes; the methods at the end give a changed copy.
 *
 * What was chosen for a source or a type stays with the slider while another one is chosen, also when the module that
 * brought it is not installed any more.
 *
 * @api
 */
interface SliderInterface extends HoldsMarkupInterface
{
    /**
     * The code of the source whose items are the slider's own
     */
    public const SOURCE_CUSTOM = 'custom';

    /**
     * Get the id
     *
     * @return int 0 for a slider that was never saved
     */
    public function getId(): int;

    /**
     * Get how many times the slider was written; a save names the one the person opened
     *
     * @return int
     */
    public function getRevision(): int;

    /**
     * Get the name, which only the people of the shop see
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Get the code a page names the slider by; made from the first name, it never changes
     *
     * @return string '' for a slider that was never saved
     */
    public function getCode(): string;

    /**
     * Whether the slider is switched on
     *
     * @return bool
     */
    public function isOn(): bool;

    /**
     * Get the days the slider is shown on
     *
     * @return PeriodInterface
     */
    public function getPeriod(): PeriodInterface;

    /**
     * Get the store views that show the slider
     *
     * @return list<int>|null null for every store view, also one made later; an empty list for none
     */
    public function getStoreIds(): ?array;

    /**
     * Get the customer groups the slider is for
     *
     * @return list<int>|null null for everybody; an empty list for nobody
     */
    public function getCustomerGroupIds(): ?array;

    /**
     * Get the heading above the slider: plain text
     *
     * @return StoreTextInterface
     */
    public function getHeading(): StoreTextInterface;

    /**
     * Get the name a screen reader reads out: plain text
     *
     * @return StoreTextInterface
     */
    public function getScreenReaderName(): StoreTextInterface;

    /**
     * Get the code of the source that is chosen
     *
     * @return string
     */
    public function getSourceCode(): string;

    /**
     * Get what is kept for a source
     *
     * @param string $code
     * @return KeptSourceInterface|null null when nobody has set anything for it, so its defaults hold
     */
    public function getSource(string $code): ?KeptSourceInterface;

    /**
     * Get what is kept for every source the slider ever had
     *
     * @return list<KeptSourceInterface>
     */
    public function getSources(): array;

    /**
     * Get the code of the type that is chosen
     *
     * @return string
     */
    public function getTypeCode(): string;

    /**
     * Get the settings kept for a type
     *
     * @param string $code
     * @return KeptSettingsInterface|null null when nobody has set anything for it, so its defaults hold
     */
    public function getType(string $code): ?KeptSettingsInterface;

    /**
     * Get the settings kept for every type the slider ever had
     *
     * @return list<KeptSettingsInterface>
     */
    public function getTypes(): array;

    /**
     * Get the fields every item has beside the ready ones
     *
     * @return list<OwnFieldInterface>
     */
    public function getOwnFields(): array;

    /**
     * Get the slider's own items in their order; they are kept while another source is chosen
     *
     * @return list<SliderItemInterface>
     */
    public function getItems(): array;

    /**
     * Get the codes of the places the slider stands in
     *
     * @return list<string>
     */
    public function getPlaces(): array;

    /**
     * Get the orders of places a save is asked to change
     *
     * @return list<PlaceOrderInterface> empty for a slider that was read from the shop
     */
    public function getPlaceOrders(): array;

    /**
     * Get the class names a theme can reach the slider by
     *
     * @return string separated by spaces
     */
    public function getCssClass(): string;

    /**
     * Get the rules of a stylesheet written for this slider alone
     *
     * @return string
     */
    public function getCss(): string;

    /**
     * Get who wrote the slider last, and when
     *
     * @return ChangeInterface|null null for a slider that did not come from the shop
     */
    public function getLastChange(): ?ChangeInterface;

    /**
     * Get the slider switched on or off
     *
     * @param bool $isOn
     * @return SliderInterface
     */
    public function switched(bool $isOn): SliderInterface;

    /**
     * Get the slider as one the shop does not have yet: under a code of its own, and with none of its items known
     *
     * @param string $code
     * @return static
     */
    public function beginning(string $code): static;

    /**
     * Get the slider with other items
     *
     * @param list<SliderItemInterface> $items
     * @return SliderInterface
     */
    public function withItems(array $items): SliderInterface;

    /**
     * Get the slider with other things kept for its sources
     *
     * @param list<KeptSourceInterface> $sources
     * @return SliderInterface
     */
    public function withSources(array $sources): SliderInterface;

    /**
     * Get the slider as the next state of the one the shop has
     *
     * The code stays the one the shop has. What the shop keeps for a source or a type this slider does not name stays
     * too, so a change of source or type loses nothing. An item the stored slider does not have is a new one.
     *
     * @param SliderInterface $stored
     * @return SliderInterface
     */
    public function following(SliderInterface $stored): SliderInterface;

    /**
     * Get a new slider with the same items and settings, switched off and standing nowhere
     *
     * @param string $name
     * @param string $code
     * @return SliderInterface
     */
    public function copy(string $name, string $code): SliderInterface;
}
