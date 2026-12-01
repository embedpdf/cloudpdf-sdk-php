<?php

namespace CloudPDF\Types;

use CloudPDF\Core\Json\JsonSerializableType;
use CloudPDF\Core\Json\JsonProperty;
use CloudPDF\Core\Types\ArrayType;

class ChangeItemFormsRepeat extends JsonSerializableType
{
    /**
     * @var ?bool $undone
     */
    #[JsonProperty('undone')]
    public ?bool $undone;

    /**
     * @var value-of<ChangeItemFormsRepeatAs> $as
     */
    #[JsonProperty('as')]
    public string $as;

    /**
     * @var array<FormField> $fields
     */
    #[JsonProperty('fields'), ArrayType([FormField::class])]
    public array $fields;

    /**
     * @var array<WidgetAnnotation> $widgets
     */
    #[JsonProperty('widgets'), ArrayType([WidgetAnnotation::class])]
    public array $widgets;

    /**
     * @var array<ChangeItemFormsRepeatDroppedItem> $dropped
     */
    #[JsonProperty('dropped'), ArrayType([ChangeItemFormsRepeatDroppedItem::class])]
    public array $dropped;

    /**
     * @var ?array<FormFieldRef> $calculationOrder
     */
    #[JsonProperty('calculationOrder'), ArrayType([FormFieldRef::class])]
    public ?array $calculationOrder;

    /**
     * @var FormMutationMeta $meta
     */
    #[JsonProperty('meta')]
    public FormMutationMeta $meta;

    /**
     * @param array{
     *   as: value-of<ChangeItemFormsRepeatAs>,
     *   fields: array<FormField>,
     *   widgets: array<WidgetAnnotation>,
     *   dropped: array<ChangeItemFormsRepeatDroppedItem>,
     *   meta: FormMutationMeta,
     *   undone?: ?bool,
     *   calculationOrder?: ?array<FormFieldRef>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->undone = $values['undone'] ?? null;
        $this->as = $values['as'];
        $this->fields = $values['fields'];
        $this->widgets = $values['widgets'];
        $this->dropped = $values['dropped'];
        $this->calculationOrder = $values['calculationOrder'] ?? null;
        $this->meta = $values['meta'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
