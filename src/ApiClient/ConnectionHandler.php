<?php

declare(strict_types=1);

namespace Siel\Acumulus\ApiClient;

use CurlHandle;
use RuntimeException;

use function is_array;

/**
 * ConnectionHandler handles HTTP connections.
 *
 * This library uses Curl for the actual connections. Connections created by Curl can be
 * reused in subsequent requests. This can improve performance if multiple requests are
 * made to the same server. The performance gain will even be bigger for SSL connections!
 * Therefore, during 1 PHP request, this handler creates and keeps a curl handle per
 * destination server. If a subsequent request to the same server is executed, that handle
 * can be reused, thereby preventing a new connection being set up.
 */
class ConnectionHandler
{
    private static ?ConnectionHandler $instance = null;

    /**
     * Singleton pattern.
     *
     * @return static
     */
    public static function getInstance(): static
    {
        static::$instance ??= new static();
        return static::$instance;
    }

    /**
     * @var CurlHandle[]
     */
    protected array $curlHandles = [];

    /**
     * Protected constructor: use {@see getInstance()}.
     */
    protected function __construct()
    {
    }

    /**
     * Opens and returns a Curl handle for the given host.
     *
     * Curl handles are stored for reuse, so we do not remvoe() them after use.
     *
     * @param string $uri
     *   The uri that will be executed. This will be used to determine the connection part
     *   (scheme://host[:port]), to see if there is already an open connection for that
     *   host.
     *   It DOES NOT set the CURLOPT_URL option.
     *
     * @return CurlHandle
     *   A curl handle. This may be an already open curl handle for the given connection
     *   part of $uri (scheme://host[:port]).
     *
     * @throws \RuntimeException
     *   curl_init() failed.
     */
    public function get(string $uri): CurlHandle
    {
        // Determine the scheme://host[:port] part to get a handle for the host.
        $key = $this->getKey($uri);

        if (!isset($this->curlHandles[$key])) {
            $this->curlHandles[$key] = curl_init();
            if (!$this->curlHandles[$key]) {
                unset($this->curlHandles[$key]);
                throw new RuntimeException(__METHOD__ . "($uri): curl_init() failed");
            }
        } else {
            // We can reuse the handle, but we should reset the options.
            curl_reset($this->curlHandles[$key]);
        }
        return $this->curlHandles[$key];
    }

    /**
     * Removes a Curl handle from the set of Curl handles.
     *
     * Should only be used in case of errors or by the destructor.
     */
    public function remove(string $uri): void
    {
        unset($this->curlHandles[$this->getKey($uri)]);
    }

    /**
     * Returns a key that functions as the key for the connection pool.
     *
     * @param string $uri
     *
     * @return string
     *   The scheme and host part of the uri that functions as the key for the
     *   connection pool.
     */
    protected function getKey(string $uri): string
    {
        $parts = parse_url($uri);
        if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            throw new RuntimeException(__METHOD__ . "($uri): not a valid uri");
        }
        $key = $parts['scheme'] . '://' . $parts['host'];
        if ((!empty($parts['port']))) {
            $key .= ':' . $parts['port'];
        }

        return $key;
    }
}
