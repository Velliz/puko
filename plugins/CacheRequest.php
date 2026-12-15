<?php

namespace plugins;

use Memcached;
use pukoframework\config\Config;

/**
 * Class CacheRequest.
 *
 * $data = CacheRequest::Key('stuff')->Get();
 * $data = CacheRequest::Key('stuff')->Set($data, $expired);   //$expired in seconds, default CACHE_EXPIRED
 * $data = CacheRequest::Key('stuff')->Delete();
 *
 * Settings in config/app.php "cache" (CACHE_* in .env). When the cache is not active, or the
 * memcached extension is not installed, every call returns false and the request goes on.
 */
class CacheRequest
{
    /**
     * @var string
     */
    protected $key;

    /**
     * @var array|string
     */
    protected $data;

    /**
     * @var null|Memcached
     */
    protected $memcached = null;

    /**
     * @var bool
     */
    protected $active = false;

    /**
     * @var int default lifetime in seconds
     */
    protected $expired = 100;

    /**
     * @var Memcached|null one connection shared by every key in the request
     */
    private static $connection = null;

    /**
     * CacheRequest constructor.
     *
     * @param $key
     */
    protected function __construct($key)
    {
        $config = Config::Data('app')['cache'] ?? [];

        $this->key = (string) $key;
        $this->expired = (int) ($config['expired'] ?? 100);
        $this->active = filter_var($config['active'] ?? false, FILTER_VALIDATE_BOOLEAN)
            && extension_loaded('memcached');

        if ($this->active) {
            if (self::$connection === null) {
                self::$connection = new Memcached();
                self::$connection->addServer(
                    $config['host'] ?? '127.0.0.1',
                    (int) ($config['port'] ?? 11211)
                );
            }
            $this->memcached = self::$connection;
        }
    }

    /**
     * @param $key
     *
     * @return CacheRequest
     */
    public static function Key($key)
    {
        return new CacheRequest($key);
    }

    /**
     * @param          $data
     * @param int|null $expired seconds, null for the configured default
     *
     * @return mixed the stored data, false when not cached
     */
    public function Set($data, $expired = null)
    {
        if (!$this->active) {
            return false;
        }
        $expired = $expired === null ? $this->expired : (int) $expired;
        if (!$this->memcached->set($this->key, $data, $expired)) {
            return false;
        }

        return $data;
    }

    /**
     * @return mixed false when missing
     */
    public function Get()
    {
        if (!$this->active) {
            return false;
        }

        return $this->memcached->get($this->key);
    }

    /**
     * @return mixed
     */
    public function Delete()
    {
        if (!$this->active) {
            return false;
        }

        return $this->memcached->delete($this->key);
    }

    /**
     * @return bool whether the cache is on and the memcached extension is loaded
     */
    public function IsActive()
    {
        return $this->active;
    }

    /**
     * @return Memcached|null
     */
    public function getObject()
    {
        return $this->memcached;
    }
}
