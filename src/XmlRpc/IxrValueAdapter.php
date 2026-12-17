<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\XmlRpc;

final class IxrValueAdapter
{
    /**
     * @param mixed $value
     * @return mixed
     */
    public static function fromNative($value)
    {
        if (class_exists('\\IXR_Value') && $value instanceof \IXR_Value) {
            return $value;
        }

        if (!class_exists('\\IXR_Value')) {
            return $value;
        }

        $type = null;
        if (is_bool($value)) {
            $type = 'boolean';
        } elseif (is_int($value)) {
            $type = 'int';
        } elseif (is_float($value)) {
            $type = 'double';
        } elseif (is_string($value)) {
            $type = 'string';
        }

        return new \IXR_Value($value, $type);
    }
}
