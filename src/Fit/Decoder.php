<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Fit;

/**
 * Reads messages out of a FIT file, the format Garmin devices record.
 *
 * Garmin's personal API has no laps or splits endpoint, so laps come from the
 * activity's original file. This only reads number fields, without scale or
 * offset, and only for the messages asked for. Strings and developer fields
 * are skipped, and arrays are only read by decodeWithArrays().
 *
 * @see https://developer.garmin.com/fit/protocol/
 */
final class Decoder
{
    /**
     * The lap message.
     */
    public const int LAP = 19;

    /**
     * The record message, one sample of the activity's data.
     */
    public const int RECORD = 20;

    /**
     * The set message, one set or rest of a strength workout.
     */
    public const int SET = 225;

    /**
     * The field that holds a message's timestamp.
     */
    public const int TIMESTAMP = 253;

    /**
     * Unpack formats and invalid values by base type number.
     *
     * The 64-bit types are left out, since PHP can't hold an unsigned 64-bit
     * value and nothing read here uses them.
     *
     * @var array<int, array{int, string, string, int|float}>
     *   Size in bytes, little and big endian unpack formats, and the value that
     *   means "no value".
     */
    private const array TYPES = [
        // Enum.
        0x00 => [1, 'C', 'C', 0xFF],
        // Signed 8 bits.
        0x01 => [1, 'c', 'c', 0x7F],
        // Unsigned 8 bits.
        0x02 => [1, 'C', 'C', 0xFF],
        // Signed 16 bits.
        0x83 => [2, 'v', 'n', 0x7FFF],
        // Unsigned 16 bits.
        0x84 => [2, 'v', 'n', 0xFFFF],
        // Signed 32 bits.
        0x85 => [4, 'V', 'N', 0x7FFFFFFF],
        // Unsigned 32 bits.
        0x86 => [4, 'V', 'N', 0xFFFFFFFF],
        // Float 32 bits. An all-ones float is NaN, which is checked separately.
        0x88 => [4, 'g', 'G', 0],
        // Float 64 bits.
        0x89 => [8, 'e', 'E', 0],
        // Unsigned 8 bits, where 0 is invalid.
        0x0A => [1, 'C', 'C', 0],
        // Unsigned 16 bits, where 0 is invalid.
        0x8B => [2, 'v', 'n', 0],
        // Unsigned 32 bits, where 0 is invalid.
        0x8C => [4, 'V', 'N', 0],
    ];

    /**
     * Reads the messages of the given types.
     *
     * @param string $fit
     *   The FIT file's bytes.
     * @param list<int> $messages
     *   The global message numbers to read, like self::LAP.
     *
     * @return array<int, list<array<int, int|float>>>
     *   The messages by global message number, in file order. Each message is
     *   its raw field values keyed by field number. A field with no value is
     *   left out. A record sent with a compressed timestamp header gets its
     *   timestamp filled in.
     *
     * @throws \UnexpectedValueException
     *   When the bytes aren't a FIT file or end early.
     */
    public static function decode(string $fit, array $messages): array
    {
        $found = [];
        foreach (self::decodeWithArrays($fit, $messages) as $number => $list) {
            $found[$number] = [];
            foreach ($list as $message) {
                $found[$number][] = array_filter($message, static fn (mixed $value): bool => !is_array($value));
            }
        }
        return $found;
    }

    /**
     * Reads the messages of the given types, with their array fields.
     *
     * A set's exercise is an array, for example, since a set can have more than
     * one.
     *
     * @param string $fit
     *   The FIT file's bytes.
     * @param list<int> $messages
     *   The global message numbers to read, like self::SET.
     *
     * @return array<int, list<array<int, int|float|list<int|float|null>>>>
     *   The messages, as from decode(). An array field is a list, where an item
     *   with no value is null. An array with no values is left out.
     *
     * @throws \UnexpectedValueException
     *   When the bytes aren't a FIT file or end early.
     */
    public static function decodeWithArrays(string $fit, array $messages): array
    {
        $length = strlen($fit);
        $header_size = $length > 0 ? ord($fit[0]) : 0;
        if ($header_size < 12 || $length < $header_size || substr($fit, 8, 4) !== '.FIT') {
            throw new \UnexpectedValueException('This is not a FIT file.');
        }
        $data_size = self::unpack('V', $fit, 4);
        $end = min($length, $header_size + (is_int($data_size) ? $data_size : 0));

        $found = array_fill_keys($messages, []);
        $definitions = [];
        $timestamp = null;
        $offset = $header_size;
        while ($offset < $end) {
            $header = ord($fit[$offset++]);
            $time_offset = null;
            if ($header & 0x80) {
                // A compressed timestamp header: a data message whose time is five
                // bits of seconds past the last timestamp.
                $local = ($header >> 5) & 0x03;
                $time_offset = $header & 0x1F;
            } elseif ($header & 0x40) {
                $local = $header & 0x0F;
                [$definitions[$local], $offset] = self::definition($fit, $offset, ($header & 0x20) !== 0, $end);
                continue;
            } else {
                $local = $header & 0x0F;
            }

            $definition = $definitions[$local] ?? null;
            if ($definition === null) {
                throw new \UnexpectedValueException(
                    sprintf('The FIT file uses local message %d before defining it.', $local),
                );
            }
            if ($offset + $definition['size'] > $end) {
                throw new \UnexpectedValueException('The FIT file ends in the middle of a message.');
            }
            $values = [];
            $field_offset = $offset;
            foreach ($definition['fields'] as [$number, $size, $base_type]) {
                $value = self::value($fit, $field_offset, $size, $base_type, $definition['big_endian']);
                if ($value === null && isset($found[$definition['global']])) {
                    $value = self::arrayValue($fit, $field_offset, $size, $base_type, $definition['big_endian']);
                }
                if ($value !== null) {
                    $values[$number] = $value;
                }
                $field_offset += $size;
            }
            $offset += $definition['size'];

            if ($time_offset !== null && $timestamp !== null) {
                $timestamp += ($time_offset - $timestamp) & 0x1F;
                $values[self::TIMESTAMP] = $timestamp;
            } elseif (is_int($values[self::TIMESTAMP] ?? null)) {
                $timestamp = $values[self::TIMESTAMP];
            }
            if (isset($found[$definition['global']])) {
                $found[$definition['global']][] = $values;
            }
        }
        return $found;
    }

    /**
     * Reads a definition message.
     *
     * @return array{array{global: int, big_endian: bool, size: int, fields: list<array{int, int, int}>}, int}
     *   The definition, with each field's number, size, and base type, and the
     *   offset after it. Developer fields are added as fields numbered -1, so
     *   they're skipped.
     *
     * @throws \UnexpectedValueException
     *   When the file ends early.
     */
    private static function definition(string $fit, int $offset, bool $developer, int $end): array
    {
        if ($offset + 5 > $end) {
            throw new \UnexpectedValueException('The FIT file ends in the middle of a definition.');
        }
        $big_endian = ord($fit[$offset + 1]) === 1;
        $global = self::unpack($big_endian ? 'n' : 'v', $fit, $offset + 2);
        $count = ord($fit[$offset + 4]);
        $offset += 5;
        if ($offset + $count * 3 > $end) {
            throw new \UnexpectedValueException('The FIT file ends in the middle of a definition.');
        }
        $fields = [];
        $size = 0;
        for ($i = 0; $i < $count; $i++, $offset += 3) {
            $field_size = ord($fit[$offset + 1]);
            $fields[] = [ord($fit[$offset]), $field_size, ord($fit[$offset + 2])];
            $size += $field_size;
        }
        if ($developer) {
            if ($offset >= $end) {
                throw new \UnexpectedValueException('The FIT file ends in the middle of a definition.');
            }
            $count = ord($fit[$offset++]);
            if ($offset + $count * 3 > $end) {
                throw new \UnexpectedValueException('The FIT file ends in the middle of a definition.');
            }
            for ($i = 0; $i < $count; $i++, $offset += 3) {
                $field_size = ord($fit[$offset + 1]);
                $fields[] = [-1, $field_size, -1];
                $size += $field_size;
            }
        }
        return [
            [
                'global' => is_int($global) ? $global : -1,
                'big_endian' => $big_endian,
                'size' => $size,
                'fields' => $fields,
            ],
            $offset,
        ];
    }

    /**
     * Reads one field's value.
     *
     * @return int|float|null
     *   The value, or NULL when it's invalid, an array, or a type not read here.
     */
    private static function value(string $fit, int $offset, int $size, int $base_type, bool $big_endian): int|float|null
    {
        $type = self::TYPES[$base_type] ?? null;
        if ($type === null || $type[0] !== $size) {
            return null;
        }
        $value = self::unpack($big_endian ? $type[2] : $type[1], $fit, $offset);
        if (is_float($value)) {
            return is_nan($value) ? null : $value;
        }
        if ($value === null || $value === $type[3]) {
            return null;
        }
        // PHP's unpack() has no signed formats with a set byte order.
        $bits = $size * 8;
        if (($base_type === 0x83 || $base_type === 0x85) && $value >= 1 << ($bits - 1)) {
            $value -= 1 << $bits;
        }
        return $value;
    }

    /**
     * Reads an array field's values.
     *
     * @return list<int|float|null>|null
     *   The values, or NULL when it isn't an array, has no values, or is a type
     *   not read here.
     */
    private static function arrayValue(string $fit, int $offset, int $size, int $base_type, bool $big_endian): ?array
    {
        $item_size = self::TYPES[$base_type][0] ?? null;
        if ($item_size === null || $size <= $item_size || $size % $item_size !== 0) {
            return null;
        }
        $values = [];
        $has_value = false;
        for ($end = $offset + $size; $offset < $end; $offset += $item_size) {
            $value = self::value($fit, $offset, $item_size, $base_type, $big_endian);
            $values[] = $value;
            $has_value = $has_value || $value !== null;
        }
        return $has_value ? $values : null;
    }

    /**
     * Unpacks one value.
     */
    private static function unpack(string $format, string $bytes, int $offset): int|float|null
    {
        $value = unpack($format, $bytes, $offset);
        $value = is_array($value) ? ($value[1] ?? null) : null;
        return is_int($value) || is_float($value) ? $value : null;
    }
}
