<?php

namespace CloudPDF\Types;

use CloudPDF\Core\Json\JsonSerializableType;
use Exception;

class FieldAssignment extends JsonSerializableType
{
    /**
     * @var (
     *    'group'
     *   |'anyone'
     *   |'unassigned'
     *   |'_unknown'
     * ) $kind
     */
    public readonly string $kind;

    /**
     * @var (
     *    FieldAssignmentGroup
     *   |FieldAssignmentAnyone
     *   |FieldAssignmentUnassigned
     *   |mixed
     * ) $value
     */
    public readonly mixed $value;

    /**
     * @param array{
     *   kind: (
     *    'group'
     *   |'anyone'
     *   |'unassigned'
     *   |'_unknown'
     * ),
     *   value: (
     *    FieldAssignmentGroup
     *   |FieldAssignmentAnyone
     *   |FieldAssignmentUnassigned
     *   |mixed
     * ),
     * } $values
     */
    private function __construct(
        array $values,
    ) {
        $this->kind = $values['kind'];
        $this->value = $values['value'];
    }

    /**
     * @param FieldAssignmentGroup $group
     * @return FieldAssignment
     */
    public static function group(FieldAssignmentGroup $group): FieldAssignment
    {
        return new FieldAssignment([
            'kind' => 'group',
            'value' => $group,
        ]);
    }

    /**
     * @param FieldAssignmentAnyone $anyone
     * @return FieldAssignment
     */
    public static function anyone(FieldAssignmentAnyone $anyone): FieldAssignment
    {
        return new FieldAssignment([
            'kind' => 'anyone',
            'value' => $anyone,
        ]);
    }

    /**
     * @param FieldAssignmentUnassigned $unassigned
     * @return FieldAssignment
     */
    public static function unassigned(FieldAssignmentUnassigned $unassigned): FieldAssignment
    {
        return new FieldAssignment([
            'kind' => 'unassigned',
            'value' => $unassigned,
        ]);
    }

    /**
     * @return bool
     */
    public function isGroup(): bool
    {
        return $this->value instanceof FieldAssignmentGroup && $this->kind === 'group';
    }

    /**
     * @return FieldAssignmentGroup
     */
    public function asGroup(): FieldAssignmentGroup
    {
        if (!($this->value instanceof FieldAssignmentGroup && $this->kind === 'group')) {
            throw new Exception(
                "Expected group; got " . $this->kind . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isAnyone(): bool
    {
        return $this->value instanceof FieldAssignmentAnyone && $this->kind === 'anyone';
    }

    /**
     * @return FieldAssignmentAnyone
     */
    public function asAnyone(): FieldAssignmentAnyone
    {
        if (!($this->value instanceof FieldAssignmentAnyone && $this->kind === 'anyone')) {
            throw new Exception(
                "Expected anyone; got " . $this->kind . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isUnassigned(): bool
    {
        return $this->value instanceof FieldAssignmentUnassigned && $this->kind === 'unassigned';
    }

    /**
     * @return FieldAssignmentUnassigned
     */
    public function asUnassigned(): FieldAssignmentUnassigned
    {
        if (!($this->value instanceof FieldAssignmentUnassigned && $this->kind === 'unassigned')) {
            throw new Exception(
                "Expected unassigned; got " . $this->kind . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }

    /**
     * @return array<mixed>
     */
    public function jsonSerialize(): array
    {
        $result = [];
        $result['kind'] = $this->kind;

        $base = parent::jsonSerialize();
        $result = array_merge($base, $result);

        switch ($this->kind) {
            case 'group':
                $value = $this->asGroup()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'anyone':
                $value = $this->asAnyone()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'unassigned':
                $value = $this->asUnassigned()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case '_unknown':
            default:
                if (is_null($this->value)) {
                    break;
                }
                if ($this->value instanceof JsonSerializableType) {
                    $value = $this->value->jsonSerialize();
                    $result = array_merge($value, $result);
                } elseif (is_array($this->value)) {
                    $result = array_merge($this->value, $result);
                }
        }

        return $result;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function jsonDeserialize(array $data): static
    {
        $args = [];
        if (!array_key_exists('kind', $data)) {
            throw new Exception(
                "JSON data is missing property 'kind'",
            );
        }
        $kind = $data['kind'];
        if (!(is_string($kind))) {
            throw new Exception(
                "Expected property 'kind' in JSON data to be string, instead received " . get_debug_type($data['kind']),
            );
        }

        $args['kind'] = $kind;
        switch ($kind) {
            case 'group':
                $args['value'] = FieldAssignmentGroup::jsonDeserialize($data);
                break;
            case 'anyone':
                $args['value'] = FieldAssignmentAnyone::jsonDeserialize($data);
                break;
            case 'unassigned':
                $args['value'] = FieldAssignmentUnassigned::jsonDeserialize($data);
                break;
            case '_unknown':
            default:
                $args['kind'] = '_unknown';
                $args['value'] = $data;
        }

        // @phpstan-ignore-next-line
        return new static($args);
    }
}
