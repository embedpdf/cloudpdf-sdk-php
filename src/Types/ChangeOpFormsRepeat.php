<?php

namespace CloudPDF\Types;

use CloudPDF\Core\Json\JsonSerializableType;
use CloudPDF\Core\Json\JsonProperty;
use CloudPDF\Core\Types\Union;
use CloudPDF\Core\Types\ArrayType;

class ChangeOpFormsRepeat extends JsonSerializableType
{
    /**
     * @var FormFieldRef $field
     */
    #[JsonProperty('field')]
    public FormFieldRef $field;

    /**
     * @var (
     *    value-of<ChangeOpFormsRepeatPagesZero>
     *   |array<PageRef>
     * ) $pages
     */
    #[JsonProperty('pages'), Union('string', [PageRef::class])]
    public string|array $pages;

    /**
     * @var ?value-of<ChangeOpFormsRepeatAs> $as
     */
    #[JsonProperty('as')]
    public ?string $as;

    /**
     * @var ?array<int> $objectNumbers
     */
    #[JsonProperty('objectNumbers'), ArrayType(['integer'])]
    public ?array $objectNumbers;

    /**
     * @param array{
     *   field: FormFieldRef,
     *   pages: (
     *    value-of<ChangeOpFormsRepeatPagesZero>
     *   |array<PageRef>
     * ),
     *   as?: ?value-of<ChangeOpFormsRepeatAs>,
     *   objectNumbers?: ?array<int>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->field = $values['field'];
        $this->pages = $values['pages'];
        $this->as = $values['as'] ?? null;
        $this->objectNumbers = $values['objectNumbers'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
