<?php

namespace CloudPDF\Types;

use CloudPDF\Core\Json\JsonSerializableType;
use CloudPDF\Core\Json\JsonProperty;
use DateTime;
use CloudPDF\Core\Types\Date;
use CloudPDF\Core\Types\ArrayType;

class FormFieldPushbutton extends JsonSerializableType
{
    /**
     * @var FormFieldRef $ref
     */
    #[JsonProperty('ref')]
    public FormFieldRef $ref;

    /**
     * @var string $name
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var value-of<FormFieldPushbuttonOrigin> $origin
     */
    #[JsonProperty('origin')]
    public string $origin;

    /**
     * @var bool $readOnly
     */
    #[JsonProperty('readOnly')]
    public bool $readOnly;

    /**
     * @var bool $required
     */
    #[JsonProperty('required')]
    public bool $required;

    /**
     * @var bool $noExport
     */
    #[JsonProperty('noExport')]
    public bool $noExport;

    /**
     * @var ?string $alternateName
     */
    #[JsonProperty('alternateName')]
    public ?string $alternateName;

    /**
     * @var ?string $mappingName
     */
    #[JsonProperty('mappingName')]
    public ?string $mappingName;

    /**
     * @var FormValueEntry $valueEntry
     */
    #[JsonProperty('valueEntry')]
    public FormValueEntry $valueEntry;

    /**
     * @var FormValueEntry $defaultValueEntry
     */
    #[JsonProperty('defaultValueEntry')]
    public FormValueEntry $defaultValueEntry;

    /**
     * @var ?PdfFieldActions $actions
     */
    #[JsonProperty('actions')]
    public ?PdfFieldActions $actions;

    /**
     * @var ?string $groupId
     */
    #[JsonProperty('groupId')]
    public ?string $groupId;

    /**
     * @var FieldAssignment $assignment
     */
    #[JsonProperty('assignment')]
    public FieldAssignment $assignment;

    /**
     * @var ?FieldSignatureLock $lockedBy
     */
    #[JsonProperty('lockedBy')]
    public ?FieldSignatureLock $lockedBy;

    /**
     * @var ?string $purpose
     */
    #[JsonProperty('purpose')]
    public ?string $purpose;

    /**
     * @var ?string $placeholder
     */
    #[JsonProperty('placeholder')]
    public ?string $placeholder;

    /**
     * @var ?string $createdBy
     */
    #[JsonProperty('createdBy')]
    public ?string $createdBy;

    /**
     * @var ?DateTime $createdAt
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $createdAt;

    /**
     * @var ?string $filledBy
     */
    #[JsonProperty('filledBy')]
    public ?string $filledBy;

    /**
     * @var ?string $filledByName
     */
    #[JsonProperty('filledByName')]
    public ?string $filledByName;

    /**
     * @var ?DateTime $filledAt
     */
    #[JsonProperty('filledAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $filledAt;

    /**
     * @var ?string $importedBy
     */
    #[JsonProperty('importedBy')]
    public ?string $importedBy;

    /**
     * @var array<FormWidget> $widgets
     */
    #[JsonProperty('widgets'), ArrayType([FormWidget::class])]
    public array $widgets;

    /**
     * @var bool $hasImage
     */
    #[JsonProperty('hasImage')]
    public bool $hasImage;

    /**
     * @var bool $takesImage Whether the push button is an image field, which a person fills with a picture: it has a widget, and every widget's press runs Acrobat's import-icon script (`event.target.buttonImportIcon()`) and nothing else.
     */
    #[JsonProperty('takesImage')]
    public bool $takesImage;

    /**
     * @param array{
     *   ref: FormFieldRef,
     *   name: string,
     *   origin: value-of<FormFieldPushbuttonOrigin>,
     *   readOnly: bool,
     *   required: bool,
     *   noExport: bool,
     *   valueEntry: FormValueEntry,
     *   defaultValueEntry: FormValueEntry,
     *   assignment: FieldAssignment,
     *   widgets: array<FormWidget>,
     *   hasImage: bool,
     *   takesImage: bool,
     *   alternateName?: ?string,
     *   mappingName?: ?string,
     *   actions?: ?PdfFieldActions,
     *   groupId?: ?string,
     *   lockedBy?: ?FieldSignatureLock,
     *   purpose?: ?string,
     *   placeholder?: ?string,
     *   createdBy?: ?string,
     *   createdAt?: ?DateTime,
     *   filledBy?: ?string,
     *   filledByName?: ?string,
     *   filledAt?: ?DateTime,
     *   importedBy?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->ref = $values['ref'];
        $this->name = $values['name'];
        $this->origin = $values['origin'];
        $this->readOnly = $values['readOnly'];
        $this->required = $values['required'];
        $this->noExport = $values['noExport'];
        $this->alternateName = $values['alternateName'] ?? null;
        $this->mappingName = $values['mappingName'] ?? null;
        $this->valueEntry = $values['valueEntry'];
        $this->defaultValueEntry = $values['defaultValueEntry'];
        $this->actions = $values['actions'] ?? null;
        $this->groupId = $values['groupId'] ?? null;
        $this->assignment = $values['assignment'];
        $this->lockedBy = $values['lockedBy'] ?? null;
        $this->purpose = $values['purpose'] ?? null;
        $this->placeholder = $values['placeholder'] ?? null;
        $this->createdBy = $values['createdBy'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
        $this->filledBy = $values['filledBy'] ?? null;
        $this->filledByName = $values['filledByName'] ?? null;
        $this->filledAt = $values['filledAt'] ?? null;
        $this->importedBy = $values['importedBy'] ?? null;
        $this->widgets = $values['widgets'];
        $this->hasImage = $values['hasImage'];
        $this->takesImage = $values['takesImage'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
