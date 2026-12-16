<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Reads typed values out of decoded JSON for the models.
 *
 * Garmin's OpenAPI document doesn't always match what the API sends, so each
 * reader returns null for a value of the wrong type instead of throwing.
 *
 * @internal
 */
final class Hydrator
{
    /**
     * Reads a whole number, rounding a float.
     *
     * Garmin sometimes sends a float, like 141.0, where its document says
     * integer. Rounding keeps the value instead of dropping it.
     *
     * @param array<mixed> $data
     */
    public static function int(array $data, string $key): ?int
    {
        $value = $data[$key] ?? null;
        if (is_int($value)) {
            return $value;
        }
        if (is_float($value) && is_finite($value) && abs($value) < PHP_INT_MAX) {
            return (int) round($value);
        }
        return null;
    }

    /**
     * Reads a number. JSON has no float type, so whole numbers count.
     *
     * @param array<mixed> $data
     */
    public static function float(array $data, string $key): ?float
    {
        $value = $data[$key] ?? null;
        return is_int($value) || is_float($value) ? (float) $value : null;
    }

    /**
     * @param array<mixed> $data
     */
    public static function string(array $data, string $key): ?string
    {
        $value = $data[$key] ?? null;
        return is_string($value) ? $value : null;
    }

    /**
     * @param array<mixed> $data
     */
    public static function bool(array $data, string $key): ?bool
    {
        $value = $data[$key] ?? null;
        return is_bool($value) ? $value : null;
    }

    /**
     * Reads an array as it is, for values the document doesn't describe.
     *
     * @param array<mixed> $data
     *
     * @return array<mixed>|null
     */
    public static function array(array $data, string $key): ?array
    {
        $value = $data[$key] ?? null;
        return is_array($value) ? $value : null;
    }

    /**
     * Reads a nested object as a model.
     *
     * @template T of object
     *
     * @param array<mixed> $data
     * @param callable(array<mixed>): T $from
     *
     * @return T|null
     */
    public static function object(array $data, string $key, callable $from): ?object
    {
        $value = $data[$key] ?? null;
        return is_array($value) ? $from($value) : null;
    }

    /**
     * Reads a list of objects as models, skipping anything that isn't one.
     *
     * @template T of object
     *
     * @param array<mixed> $data
     * @param callable(array<mixed>): T $from
     *
     * @return list<T>|null
     */
    public static function list(array $data, string $key, callable $from): ?array
    {
        $value = $data[$key] ?? null;
        if (!is_array($value)) {
            return null;
        }
        $list = [];
        foreach ($value as $item) {
            if (is_array($item)) {
                $list[] = $from($item);
            }
        }
        return $list;
    }

    /**
     * Reads an object of objects as models, keyed as Garmin keys them.
     *
     * @template T of object
     *
     * @param array<mixed> $data
     * @param callable(array<mixed>): T $from
     *
     * @return array<string, T>|null
     */
    public static function map(array $data, string $key, callable $from): ?array
    {
        $value = $data[$key] ?? null;
        if (!is_array($value)) {
            return null;
        }
        $map = [];
        foreach ($value as $name => $item) {
            if (is_array($item)) {
                $map[(string) $name] = $from($item);
            }
        }
        return $map;
    }

    /**
     * Reads an object of numbers, keyed as Garmin keys them.
     *
     * @param array<mixed> $data
     *
     * @return array<string, float>|null
     */
    public static function floatMap(array $data, string $key): ?array
    {
        $value = $data[$key] ?? null;
        if (!is_array($value)) {
            return null;
        }
        $map = [];
        foreach ($value as $name => $item) {
            if (is_int($item) || is_float($item)) {
                $map[(string) $name] = (float) $item;
            }
        }
        return $map;
    }

    /**
     * @param array<mixed> $data
     *
     * @return list<string>|null
     */
    public static function strings(array $data, string $key): ?array
    {
        $value = $data[$key] ?? null;
        return is_array($value) ? array_values(array_filter($value, is_string(...))) : null;
    }

    /**
     * @param array<mixed> $data
     *
     * @return list<int>|null
     */
    public static function ints(array $data, string $key): ?array
    {
        $value = $data[$key] ?? null;
        return is_array($value) ? array_values(array_filter($value, is_int(...))) : null;
    }

    /**
     * @param array<mixed> $data
     *
     * @return list<float>|null
     */
    public static function floats(array $data, string $key): ?array
    {
        $value = $data[$key] ?? null;
        if (!is_array($value)) {
            return null;
        }
        $list = [];
        foreach ($value as $item) {
            if (is_int($item) || is_float($item)) {
                $list[] = (float) $item;
            }
        }
        return $list;
    }

    /**
     * Reads rows of raw values, like Body Battery's [timestamp, level] pairs.
     *
     * Garmin describes each row's columns in a separate descriptor list, so
     * the values are left as they are.
     *
     * @param array<mixed> $data
     *
     * @return list<list<mixed>>|null
     */
    public static function rows(array $data, string $key): ?array
    {
        $value = $data[$key] ?? null;
        if (!is_array($value)) {
            return null;
        }
        $rows = [];
        foreach ($value as $row) {
            if (is_array($row)) {
                $rows[] = array_values($row);
            }
        }
        return $rows;
    }
}
