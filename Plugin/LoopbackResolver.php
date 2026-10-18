<?php
declare(strict_types=1);

/**
 * ============================================================
 *  SMCstylus_StagingBridge – Loopback Resolver
 * ============================================================
 *
 * Lets this staging container reach the neighbouring local
 * services, which are published under the reserved `.localhost`
 * TLD (the API, the WordPress sites, the other apps).
 *
 * The problem it solves: glibc answers every `.localhost` name
 * with loopback before /etc/hosts or DNS are consulted, so such a
 * name always resolves to the calling container itself. An
 * extra_hosts entry, a Docker network alias and the embedded
 * resolver are all powerless against it — verified here, not
 * assumed. Pinning the address at the cURL level is the only way
 * through, and it is what the WordPress stack on this machine
 * already does for the same reason.
 *
 * What it deliberately does NOT do: weaken TLS. Only the address
 * is pinned, so the certificate must still match the requested
 * hostname and chain to a trusted CA — the mkcert development
 * root is installed in the image for exactly that.
 *
 * It is inert outside this setup: it acts only on names under the
 * reserved `.localhost` TLD, which cannot exist in production, and
 * only when a host gateway is actually mapped into the container.
 * Bare `localhost` is left alone: inside the container it means the
 * container itself, and a call there must stay there.
 *
 * @package   SMCstylus_StagingBridge
 * @category  Plugin
 * @version   1.2.0
 * @license   MIT
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com>
 * @author    SMCstylus Dev Team <https://www.smcstylus.com/>
 */

namespace SMCstylus\StagingBridge\Plugin;

use Magento\Framework\HTTP\Client\Curl;
use SMCstylus\MainCore\Logger\LoggerManager;

class LoopbackResolver
{
    /**
     * Docker maps this name to the host when the compose file asks for it.
     */
    private const GATEWAY_HOST = 'host.docker.internal';

    /**
     * Resolved gateway address, false when unavailable, null when not looked
     * up yet. Cached because a request may go through several calls.
     *
     * @var string|false|null
     */
    private $gateway;

    public function __construct(private readonly LoggerManager $loggerManager)
    {
    }

    /**
     * === SECTION: Before get
     *
     * @param Curl $subject
     * @param string $uri
     * @return array{0:string}
     */
    public function beforeGet(Curl $subject, $uri)
    {
        $this->pin($subject, (string)$uri);

        return [$uri];
    }

    /**
     * === SECTION: Before post
     *
     * @param Curl $subject
     * @param string $uri
     * @param array|string $params
     * @return array{0:string,1:mixed}
     */
    public function beforePost(Curl $subject, $uri, $params)
    {
        $this->pin($subject, (string)$uri);

        return [$uri, $params];
    }

    /**
     * Pin a `*.localhost` host to the container's host gateway.
     */
    private function pin(Curl $subject, string $uri): void
    {
        $host = strtolower(rtrim((string)parse_url($uri, PHP_URL_HOST), '.'));
        if (substr($host, -10) !== '.localhost' || $host === '.localhost') {
            return;
        }

        $gateway = $this->gateway();
        if ($gateway === false) {
            $this->loggerManager->getForModule('SMCstylus_StagingBridge')
                ->warning('Local address left unpinned: the gateway host does not resolve', ['host' => $host, 'gateway' => self::GATEWAY_HOST]);
            return;
        }

        $port = (int)parse_url($uri, PHP_URL_PORT);
        if ($port <= 0) {
            $port = strtolower((string)parse_url($uri, PHP_URL_SCHEME)) === 'https' ? 443 : 80;
        }

        try {
            // setOption() adds to the caller's own options; setOptions() would
            // replace them, silently dropping e.g. its timeout or TLS settings.
            $subject->setOption(CURLOPT_RESOLVE, [$host . ':' . $port . ':' . $gateway]);
        } catch (\Throwable $e) {
            // A transport that will not take the option simply stays unpinned;
            // the caller then fails exactly as it would without this module.
            $this->loggerManager->getForModule('SMCstylus_StagingBridge')
                ->warning('Local address left unpinned', ['host' => $host, 'error' => $e->getMessage()]);
        }
    }

    /**
     * @return string|false
     */
    private function gateway()
    {
        if ($this->gateway === null) {
            $resolved = gethostbyname(self::GATEWAY_HOST);
            $this->gateway = ($resolved !== self::GATEWAY_HOST && filter_var($resolved, FILTER_VALIDATE_IP) !== false)
                ? $resolved
                : false;
        }

        return $this->gateway;
    }
}
