<?php
/**
 * Not all constants may have actual usages, in that case they are here for
 * completeness and future use/auto-completion.
 *
 * @noinspection PhpUnused
 */

declare(strict_types=1);

namespace Siel\Acumulus;

/**
 * Meta defines string constants for meta tags used in Acumulus API messages.
 *
 * Metadata can be added to the Acumulus invoice structure for reasons of
 * support or to pass additional information from the creator phase to the
 * completor phase. In the latter case, some metadata is expected to be present
 * though perhaps only under certain conditions,  e.g. when a vat rate is
 * missing.
 *
 * Meta tags start with 'meta-', except the tags 'unitPriceInc' and 'vatAmount',
 * for which one could imagine that one day the Acumulus API would accept these
 * instead of 'unitPrice' and 'vatRate'. With either choice, Acumulus can
 * correctly process the invoice line.
 */
interface Meta
{
    /**
     * Set of JSON_encode flags we use to improve readability of metadata in XML messages.
     * Also see {@see \Siel\Acumulus\Helpers\Log::JsonFlags}.
     */
    public const JsonFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION;
    public const JsonFlagsLooseType = Meta::JsonFlags | JSON_NUMERIC_CHECK;

    // Tags that may be used on multiple levels.
    /**
     * The internal id of the level it is part of:
     * - Addresses (if available separately)
     * - Order line (Creator->Event: WooCommerce and Magento only).
     * - Customer (available via contactYourId)
     */
    public const Id = 'meta-id';
    public const AddressId = 'meta-address-id'; // to distinguish it from customer id.
    /**
     * Messages can be added at any level and are placed at the level it applies to
     * (order, order line, ...). It tells that the code discovered a problem (warning) or
     * just gives some more info on what it did or how it obtained some value (info or
     * notice). Warnings are often the result of a failing sanity check.
     */
    public const Exception = 'meta-exception';
    public const Error = 'meta-error';
    public const Warning = 'meta-warning';
    public const Notice = 'meta-notice';
    public const Info = 'meta-info';
    public const Success = 'meta-success';
    public const Debug = 'meta-debug';

    // Customer + addresses:
    public const MainAddressType = 'meta-main-address-type';
    public const ShopVatBasedOn = 'meta-shop-vat-based-on';
    public const ShopCountryId = 'meta-shop-country-code';
    public const ShopCountryName = 'meta-shop-country-name';
    public const SubType = 'meta-sub-type';

    // Invoice:
    public const SourceType = 'meta-source-type';
    public const SourceId = 'meta-source-id';
    public const SourceReference = 'meta-source-reference';
    public const SourceStatus = 'meta-source-status';
    public const SourceDate = 'meta-source-date';
    /**
     * We store the current value of this setting, or null if the shop does not have such
     * a setting, like PrestaShop and HikaShop which let users enter one of the prices and
     * then compute the other.
     */
    public const ProductPricesIncludeVat = 'meta-product-prices-include-vat';
    /**
     * WHMCS invoice items contain 1 amount column, which contains the product price at
     * the moment of ordering/renewing it. Whether that price includes tax or not depends
     * on the value of the ProductPricesIncludeVat setting at the moment of the order was
     * placed which is not necessarily the current value. Therefore, we determine so based
     * on comparing the totals and store that in this separate meta value.
     *
     * Only used in WHMCS.
     */
    public const InvoicePricesIncludeVat = 'meta-invoice-prices-include-vat';

    // Shop order linked to this source (if existing and different).
    public const ShopOrderId = 'meta-shop-order-id';

    // Shop invoice linked to this source (if existing).
    public const ShopInvoiceId = 'meta-shop-invoice-id';
    public const ShopInvoiceReference = 'meta-shop-invoice-reference';
    public const ShopInvoiceDate = 'meta-shop-invoice-date';
    /**
     * Support: the payment method used for this order or refund.
     */
    public const PaymentMethod = 'meta-payment-method';
    /**
     * Creator->Completor
     */
    public const Currency = 'meta-currency';

    /**
     * Invoice: Source totals meta tags.
     */
    public const Totals = 'meta-totals';
    /**
     * Invoice: Source vat breakdown (usage: OpenCart?, ???).
     */
    public const VatBreakdown = 'meta-vat-breakdown';
    /**
     * Creator -> Completor: the total amount ex vat of the invoice.
     */
    public const InvoiceAmount = 'meta-total-amount';
    /**
     * Creator -> Completor: the total amount inc vat of the invoice.
     */
    public const InvoiceAmountInc = 'meta-total-amountinc';
    /**
     * Creator -> Completor: the total vat amount of the invoice.
     */
    public const InvoiceVatAmount = 'meta-total-vatamount';

    // Settings:
    public const AddEmailAsPdfSection = 'meta-add-emailaspdf-section';

    // Line: Price and vat related meta tags.
    /**
     * Creator -> Completor/Strategy: Unit price inc (in addition to field unitprice).
     */
    public const UnitPriceInc = 'unitpriceinc';
    /**
     * WHMCS Creator -> Completor/Strategy: VAT was applied to the line?.
     */
    public const Taxed = 'meta-taxed';
    /**
     * Creator -> Completor/Strategy: Amount of vat (per unit) (in addition to
     * vatrate).
     */
    public const VatAmount = 'vatamount';
    /**
     * Creator -> Completor/Strategy: How we got the vat rate (which source, or
     * how we computed it).
     */
    public const VatRateSource = 'meta-vatrate-source';
    /**
     * The minimum vat rate in case we have to compute it using 2 non-exact
     * amounts.
     */
    public const VatRateMin = 'meta-vatrate-min';
    /**
     * The maximum vat rate in case we have to compute it using 2 non-exact
     * amounts.
     */
    public const VatRateMax = 'meta-vatrate-max';
    /**
     * Debug: what fields have been calculated as opposed to fetched from the webshop.
     */
    public const FieldsCalculated = 'meta-fields-calculated';
    /**
     * Instruction: if and what price to recalculate when the exact vat rate is known.
     * Can be 'unitprice' or 'unitPriceInc' or not set.
     */
    public const RecalculatePrice = 'meta-recalculate-price';
    /**
     * Support: whether the unit price(inc) has been recalculated.
     */
    public const RecalculatedPrice = 'meta-did-recalculate';
    /**
     * Support: unit price(inc) as it was before being recalculated.
     */
    public const RecalculateOldPrice = 'meta-recalculate-old-price';
    /**
     * Creator -> Completor: (current) vat rate(s) looked up from e.g. the
     * product or shipping settings.
     */
    public const VatRateLookup = 'meta-vatrate-lookup';
    /**
     * Support: (current) name(s) of the looked up vat rate(s).
     */
    public const VatRateLookupLabel = 'meta-vatrate-lookup-label';
    /**
     * Support: source of the looked up vat rate.
     */
    public const VatRateLookupSource = 'meta-vatrate-lookup-source';
    /**
     * Support: matches of the looked up vat rate(s) with possible vat rates.
     */
    public const VatRateLookupMatches = 'meta-vatrate-lookup-matches';
    /**
     * Completor -> Strategy: Possible vat rates that lie in the VatRateMin to
     * VatRateMax range.
     */
    public const VatRateRangeMatches = 'meta-vatrate-range-matches';
    /**
     * Creator -> Completor: (current) vat class id looked up from e.g. the
     * product or shipping settings. Can be used to differentiate between vat
     * type 1 and 6 when a foreign vat rate equals that of NL.
     */
    public const VatClassId = 'meta-vatclass-id';
    /**
     * Support: (current) vat class name looked up from e.g. the
     * product or shipping settings.
     */
    public const VatClassName = 'meta-vatclass-name';

    /**
     * Support: whether this is or may be a margin product.
     * true|false|null (unknown)
     */
    public const MarginLine = 'meta-margin-line';
    public const MarginLineOldUnitPrice = 'meta-margin-line-old-unitprice';

    // Line: Line amounts related meta tags.
    /**
     * Support: line amount ex vat, equals quantity * unit price, but can have a
     * higher precision.
     */
    public const LineAmount = 'meta-line-amount';
    /**
     * Support: line amount inc vat, equals quantity * unit price inc, but can
     * have a higher precision.
     */
    public const LineAmountInc = 'meta-line-amountinc';
    /**
     * Support: line vat amount, equals quantity * vat amount, but can have a
     * higher precision.
     */
    public const LineVatAmount = 'meta-line-vatamount';
    /**
     * Creator->Strategy: the discount amount ex vat that was applied to this
     * line (used by the SplitKnownDiscountLine strategy, PS+MA).
     * Is expected to be negative on orders, positive on credit notes.
     */
    public const LineDiscountAmount = 'meta-line-discount-amount';
    /**
     * Creator->Strategy: the discount amount inc vat that was applied to this
     * line (used by the SplitKnownDiscountLine strategy, PS+MA).
     * Is expected to be negative on orders, positive on credit notes.
     */
    public const LineDiscountAmountInc = 'meta-line-discount-amountinc';
    public const LineDiscountAmountIncCorrected = 'meta-line-discount-amountinc-corrected';
    /**
     * Creator -> Strategy: the discount vat amount that was applied to this
     * line (used by the SplitKnownDiscountLine strategy, PS+MA).
     * Is expected to be negative on orders, positive on credit notes.
     */
    public const LineDiscountVatAmount = 'meta-line-discount-vatamount';

    // Line: Precision related meta tags.
    /** Support: the precision of the unit price ex vat. */
    public const PrecisionUnitPrice = 'meta-unitprice-precision';
    /**
     * Support: the precision of the unit price inc. vat.
     */
    public const PrecisionUnitPriceInc = 'meta-unitpriceinc-precision';
    /**
     * Support: the precision of the cost price.
     */
    public const PrecisionCostPrice = 'meta-costprice-precision';
    /**
     * Support: the precision of the vat amount.
     */
    public const PrecisionVatAmount = 'meta-vatamount-precision';

    // Invoice: Lines totals meta tags.
    /** Completor: the total amount ex vat of the invoice lines. */
    public const LinesAmount = 'meta-lines-amount';
    /**
     * Completor: the total amount inc vat of the invoice lines.
     */
    public const LinesAmountInc = 'meta-lines-amountinc';
    /**
     * Completor: the total vat amount of the invoice lines.
     */
    public const LinesVatAmount = 'meta-lines-vatamount';
    /**
     * Completor: which of the line totals are incomplete because that amount is
     * not (yet) known for all lines.
     */
    public const LinesIncomplete = 'meta-lines-incomplete';

    // Invoice: Vat type related meta tags.
    /**
     * Completor: Possible vat types for this line.
     */
    public const VatTypesPossible = 'meta-vattypes-possible';
    /**
     * Completor: Possible vat types for this invoice (and shop settings).
     */
    public const VatTypesPossibleInvoice = 'meta-vattypes-possible-invoice';
    /**
     * Completor: Union of possible vat types for the invoice lines.
     */
    public const VatTypesPossibleInvoiceLinesUnion = 'meta-vattypes-possible-lines-union';
    /**
     * Completor: Intersection of possible vat types for the invoice lines.
     */
    public const VatTypesPossibleInvoiceLinesIntersection = 'meta-vattypes-possible-lines-intersection';
    /**
     * Completor: Where was the choice for the vat type made?
     */
    public const VatTypeSource = 'meta-vattype-source';

    // Line: Parent - Children related meta tags.
    /**
     * Support: the index of the parent line this child belonged to before
     * flattening.
     */
    public const ParentIndex = 'meta-parent-index';
    /**
     * Collector: indicating whether we are collecting a child.
     */
    public const IsChild = 'meta-is-child';
    /**
     * Support: the number of child lines this parent line had before
     * flattening.
     */
    public const NumberOfChildren = 'meta-children-count';
    /**
     * Support: the number of child lines this parent line had before
     * flattening but which are no longer shown.
     */
    public const ChildrenNotShown = 'meta-children-not-shown';
    /**
     * Support: the number of child lines this parent line had before
     * flattening and which are merged into it.
     */
    public const ChildrenMerged = 'meta-children-merged';
    /**
     * Support: the index of a parent, referred to by the meta info ParentIndex
     * above.
     */
    public const Parent = 'meta-parent';

    // Line: WooCommerce bundle products plugin support.
    public const BundleId = 'meta-bundle-id';
    public const BundleParentId = 'meta-bundle-parent-id';
    public const BundleVisible = 'meta-bundle-visible';
    public const BundleChildrenLineAmount = 'meta-bundle-children-line-amount';
    public const PrecisionBundleChildrenLineAmount = 'meta-bundle-children-line-amount-precision';
    public const BundleChildrenLineAmountInc = 'meta-bundle-children-line-amountinc';
    public const PrecisionBundleChildrenLineAmountInc = 'meta-bundle-children-line-amountinc-precision';

    // Line: Other meta tags.
    public const ProductId = 'meta-product-id';
    /**
     * Creator->Event: the internal product type of the order item line product
     * (Magento only).
     */
    public const ProductType = 'meta-product-type';
    /**
     * Creator->Strategy: boolean that indicates if this line may be split into
     * multiple lines to divide it over multiple vat rates during the strategy
     * phase.
     */
    public const StrategySplit = 'meta-strategy-split';

    // Invoice: Other meta tags.
    /**
     * Support: prefix for an entry that describes the parameters used in 1 try
     * of a strategy.
     */
    public const CompletorStrategy = 'meta-completor-strategy-';
    /**
     * Support: the input to the strategy phase.
     */
    public const CompletorStrategyInput = 'meta-completor-strategy-input-';
    /**
     * Support: the name(s) of the strategy(ies) that were successful in
     * completing this line.
     */
    public const CompletorStrategyUsed = 'meta-completor-strategy-used';
    /**
     * Support: the names of the strategies that were not tried because their
     * preconditions failed.
     */
    public const CompletorStrategyPreconditionFailed = 'meta-completor-strategy-precondition-failed';
    /**
     * Collector: indicates that the AcumulusObject having this metadata value set,
     * probably an (item) Line, should not be added to the collection of (child) lines.
     *
     * Uses:
     * - Magento: child lines that also appear on their own as a main item
     * - LineCollector: shops that are not yet converted to collecting shipping lines.
     */
    public const DoNotAdd = 'meta-do-not-add';
    /**
     * Collector: indicates that a (single) child line is the ame as the parent, actually,
     * it is the chosen variant/option: Merge info from both into the parent line, not
     * waiting for the Completor phase.
     *
     * Uses: Magento
     */
    public const ChildSameAsParent = 'meta-child-same-as-parent';

    // Stock transaction.
    /**
     * Support: source of the Acumulus product id when adding a stock transaction: 'local'
     * (cached during a previous lookup) or 'remote' (fresh lookup).
     */
    public const AcumulusProductIdSource = 'meta-acumulus-product-id-source';
    /**
     * Collector: field specification of the field, property, method, meta field, or
     * whatever, that contains the product reference used to match against the Acumulus
     * catalogue.
     */
    public const MatchShopFieldSpecification = 'meta-match-shop-field';
    /**
     * Collector: expanded value of the field specification that thus should contain the
     * product reference used to match against the Acumulus catalogue.
     */
    public const MatchShopValue = 'meta-match-shop-value';
    /**
     * Collector: Name of the Acumulus field to match against.
     *
     * The value in {@see Meta::MatchAcumulusField}, being the result of expanding
     * {@see Meta::MatchShopFieldSpecification}, should ideally result in exactly 1
     * product when used as filter for the product picklist. Unfortunately, the product
     * picklist filters strings on "contains" not on being equal, thus a SKU that also
     * appears as a substring in another SKU or as an EAN gives multiple results.
     *
     * To get the correct match if multiple results are returned, it is possible to
     * specify on which field should be filtered. This is a filter on top of the product
     * pick list filter form the API and filters on full string equality, not contained
     * in.
     */
    public const MatchAcumulusField = 'meta-match-acumulus-field';
}
