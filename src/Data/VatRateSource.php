<?php

declare(strict_types=1);

namespace Siel\Acumulus\Data;

/**
 * VatRateSource defines the possible ways of how the vat rate has been
 * obtained.
 *
 * PHP8.1: enumeration.
 */
interface VatRateSource
{
    /** Indicates that the vat rate came from a mapping. */
    public const Mapped = 'mapped';
    /**
     * Indicates that the vat rate was set during the collection phase, but not via a
     * mapping. (Known uses: {@see \Siel\AcumulusMa2\Observer\AcumulusInvoiceCollectAfter::supportSisow()}
     * and {@see \Siel\Acumulus\Joomla\HikaShop\Collectors\ShippingLineCollector::collectLogicFields()}.)
     */
    public const Collector_Logic = 'collector-logic';
    /** Indicates that the vat rate is 0 because a 0 vat amount was detected. */
    public const No_Vat_Detected = 'no-vat-detected';
    /** Indicates that the vat rate is to be calculated based on a range. @todo: correct? */
    public const Calculated = 'calculated';
    /** Indicates that the vat rate was determined during completion, probably lookup. @todo: correct? */
    public const Completor = 'completor';
    /** Indicates that the vat rate is to be determined during the strategy phase. @todo: correct? */
    public const Strategy = 'strategy';
    /** Indicates that the vat rate is to be taken from the parent. @todo: correct? */
    public const Parent = 'parent';
    /** Indicates that the vat rate is to be taken from the children. @todo: correct? */
    public const Child = 'child';
    /** @todo: when used? */
    public const Creator_Missing_Amount = 'creator-missing-amount';
    /** @todo: when used? */
    public const Completor_Range = 'completor-range';
    /** @todo: when used? */
    public const Completor_Lookup = 'completor-lookup';
    /** @todo: when used? */
    public const Completor_Range_Lookup = 'completor-range-lookup';
    /** @todo: when used? */
    public const Completor_Range_Lookup_Foreign = 'completor-range-lookup-foreign';
    /** @todo: when used? */
    public const Completor_Max_Appearing = 'completor-max-appearing';
    /** Indicates that the vat rate was determined during the strategy phase. @todo: correct? */
    public const Strategy_Completed = 'strategy-completed';
    /** Indicates that the vat rate was taken from the children. @todo: correct? */
    public const Copied_From_Children = 'copied-from-children';
    /** Indicates that the vat rate was taken from the parent. @todo: correct? */
    public const Copied_From_Parent = 'copied-from-parent';
    /** @todo: when used? */
    public const Corrected_NoVat = 'corrected-no-vat';
}
