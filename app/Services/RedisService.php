<?php
namespace App\Services;

use DateTime;
use Predis\Client;
use Predis\Response\Status;
use Psr\SimpleCache\CacheInterface;

class RedisService {
    private static Client $redis;

    public static function init() {
        if (!isset(self::$redis)) {
            self::$redis = new Client();
            self::$redis->connect('hostname', "6379");
            // self::$redis->auth('password');

            // echo self::$redis->get();
        }
    }

    public static function get(string $key, mixed $default = null, bool $json = true): mixed {
        $value  = self::$redis->get($key);

        return (($value === false || $value == null) ? $default : ($json ? json_decode($value) : $value));
    }

    
    public static function set(string $key, mixed $value, null|int|\DateInterval $ttl = null, bool $json = true): Status {
        if ($ttl instanceof \DateInterval) {
            $ttl = (new DateTime('@@'))->add($ttl)->getTimestamp();
        }

        return self::$redis->set($key, $json ? json_encode($value ?? []) : $value, 'EX', $ttl);
    }


    public static function delete(string $key): bool {
       return self::$redis->del($key) === 1;
    }

    public static function clear(): bool {
        return self::$redis->flushDB();
    }

    public static function getMultiple(iterable $keys, mixed $default = null): iterable {
        $values = self::$redis->mGet((array) $keys);
        $result = [];

        foreach ($values as $i => $value) {
            $result[$keys[$i]] = $value === false ? $default : $value;
        }

        return $result;
    }


    public static function setMultiple(iterable $values, null|int|\DateInterval $ttl = null): Status {
        $values = (array) $values;
        $result = self::$redis->mSet($values);

        if ($ttl !== null) {
            if ($ttl instanceof \DateInterval) {
                $ttl = (new DateTime('@@'))->add($ttl)->getTimestamp();
            }

            foreach (array_keys($values) as $key) {
                self::$redis->expire($key, (int) $ttl);
            }
        }

        return $result;
    }

    public static function deleteMultiple(iterable $keys): bool {
        $keys = (array) $keys;

        return self::$redis->del($keys) === count($keys);
    }


    public static function has(string $key): bool {
        return self::$redis->exists($key);
    }
}

?>