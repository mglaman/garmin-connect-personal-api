<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Tests\Fit;

/**
 * Builds small FIT files for tests.
 *
 * Real activity files have the coordinates of every second of a run, so tests
 * build their own instead of keeping one in the repository.
 */
final class FitFileBuilder
{
    /**
     * Pack formats by base type, little endian.
     */
    private const array FORMATS = [
        0x00 => 'C',
        0x02 => 'C',
        0x83 => 'v',
        0x84 => 'v',
        0x86 => 'V',
        0x8C => 'V',
    ];

    /**
     * The messages, as bytes.
     */
    private string $records = '';

    /**
     * Field base types by local message type, for writing data messages.
     *
     * @var array<int, list<int>>
     */
    private array $types = [];

    /**
     * Adds a definition message.
     *
     * @param int $local
     *   The local message type, 0 to 15.
     * @param int $global
     *   The global message number.
     * @param array<int, int> $fields
     *   Base types keyed by field number, in the order data is written.
     * @param int $developer_bytes
     *   The size of one developer field to add, or 0 for none.
     */
    public function define(int $local, int $global, array $fields, int $developer_bytes = 0): self
    {
        $header = 0x40 | $local | ($developer_bytes > 0 ? 0x20 : 0);
        $this->records .= pack('CCCvC', $header, 0, 0, $global, count($fields));
        foreach ($fields as $number => $type) {
            $this->records .= pack('CCC', $number, self::size($type), $type);
        }
        if ($developer_bytes > 0) {
            $this->records .= pack('CCCC', 1, 0, $developer_bytes, 0);
        }
        $this->types[$local] = array_values($fields);
        return $this;
    }

    /**
     * Adds a big-endian definition message with unsigned 16-bit fields.
     *
     * @param int $local
     *   The local message type, 0 to 15.
     * @param int $global
     *   The global message number.
     * @param list<int> $fields
     *   The field numbers.
     * @param list<int> $values
     *   The values, written right after the definition.
     */
    public function bigEndian(int $local, int $global, array $fields, array $values): self
    {
        $this->records .= pack('CCCnC', 0x40 | $local, 0, 1, $global, count($fields));
        foreach ($fields as $number) {
            $this->records .= pack('CCC', $number, 2, 0x84);
        }
        $this->records .= pack('C', $local);
        foreach ($values as $value) {
            $this->records .= pack('n', $value);
        }
        return $this;
    }

    /**
     * Adds a message with unsigned 16-bit fields, where a field can be an array.
     *
     * @param int $local
     *   The local message type, 0 to 15.
     * @param int $global
     *   The global message number.
     * @param array<int, list<int>> $fields
     *   Each field's values, keyed by field number.
     */
    public function arrays(int $local, int $global, array $fields): self
    {
        $this->records .= pack('CCCvC', 0x40 | $local, 0, 0, $global, count($fields));
        foreach ($fields as $number => $values) {
            $this->records .= pack('CCC', $number, count($values) * 2, 0x84);
        }
        $this->records .= pack('C', $local);
        foreach ($fields as $values) {
            $this->records .= pack('v*', ...$values);
        }
        return $this;
    }

    /**
     * Adds a data message.
     *
     * @param int $local
     *   The local message type it was defined with.
     * @param list<int> $values
     *   The values, in the definition's field order.
     * @param string $developer
     *   The developer field's bytes, if the definition has one.
     */
    public function data(int $local, array $values, string $developer = ''): self
    {
        $this->records .= pack('C', $local);
        foreach ($this->types[$local] as $i => $type) {
            $this->records .= pack(self::FORMATS[$type], $values[$i]);
        }
        $this->records .= $developer;
        return $this;
    }

    /**
     * Adds a data message with a compressed timestamp header.
     *
     * @param int $local
     *   The local message type, 0 to 3.
     * @param int $time_offset
     *   The low five bits of the timestamp.
     * @param list<int> $values
     *   The values, in the definition's field order.
     */
    public function compressed(int $local, int $time_offset, array $values): self
    {
        $this->records .= pack('C', 0x80 | ($local << 5) | ($time_offset & 0x1F));
        foreach ($this->types[$local] as $i => $type) {
            $this->records .= pack(self::FORMATS[$type], $values[$i]);
        }
        return $this;
    }

    /**
     * Gets the file's bytes, with a 12-byte header and an unchecked CRC.
     */
    public function build(): string
    {
        return pack('CCvV', 12, 0x20, 2132, strlen($this->records)) . '.FIT' . $this->records . "\0\0";
    }

    /**
     * Gets a base type's size in bytes.
     */
    private static function size(int $type): int
    {
        return match ($type) {
            0x83, 0x84 => 2,
            0x86, 0x8C => 4,
            default => 1,
        };
    }
}
