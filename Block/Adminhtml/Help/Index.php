<?php
declare(strict_types=1);

/**
 * ============================================================
 *  SMCstylus_StagingBridge – Help page block
 * ============================================================
 *
 * The bridge manual. Content only: the shared template in
 * SMCstylus_MainCore turns these sections into the page.
 *
 * @package   SMCstylus_StagingBridge
 * @category  Block
 * @version   1.0.2
 * @license   MIT
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com>
 * @author    SMCstylus Dev Team <https://www.smcstylus.com/>
 */

namespace SMCstylus\StagingBridge\Block\Adminhtml\Help;

use SMCstylus\MainCore\Block\Adminhtml\AbstractHelp;

class Index extends AbstractHelp
{
    /**
     * @inheritdoc
     */
    public function getModuleSystemName(): string
    {
        return 'SMCstylus_StagingBridge';
    }

    /**
     * @inheritdoc
     */
    public function getIconClass(): string
    {
        return 'ri-route-line';
    }

    /**
     * @inheritdoc
     */
    public function getConfigUrl(): ?string
    {
        return null;
    }

    /**
     * @inheritdoc
     */
    public function getAboutUrl(): ?string
    {
        return $this->getUrl('smcstagingbridge/about/index');
    }

    /**
     * @inheritdoc
     */
    public function getDocSections(): array
    {
        return [
            [
                'id' => 'connects',
                'title' => (string)__('What it does and what it connects'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('This module has one functional piece: `SMCstylus\StagingBridge\Plugin\LoopbackResolver`, wired in `etc/di.xml` onto `Magento\Framework\HTTP\Client\Curl` with `beforeGet` and `beforePost`. Every outbound call Magento makes through that client, from any module, passes through it. Nothing else in the codebase needs to know the bridge exists.')],
                    ['type' => 'p', 'text' => (string)__('What it connects: this staging container to the other local services running on the same host machine, such as the site\'s own API and any WordPress installs, all published under the reserved `.localhost` TLD. It carries no application data of its own. For each outbound call it only changes which network address a hostname resolves to, and only for the duration of that one call.')],
                    ['type' => 'note', 'text' => (string)__('The plugin inspects only the request\'s host. It never reads or changes the request body, headers, credentials, or the response.')],
                ],
            ],
            [
                'id' => 'how-it-works',
                'title' => (string)__('How the pinning works'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('Inside a container, glibc resolves **every** `.localhost` name to loopback before `/etc/hosts` or DNS are consulted, so such a name always points back at the container itself. An `extra_hosts` entry, a Docker network alias and the embedded resolver are all powerless against this; pinning the address at the cURL level is the only layer that can override it.')],
                    ['type' => 'ol', 'items' => [
                        (string)__('Before a `GET` or `POST` call leaves the Curl client, the plugin reads the target host from the request URI.'),
                        (string)__('If the host does not end in `.localhost`, the plugin does nothing and the call proceeds unchanged. Bare `localhost` is left alone too: inside the container it means the container itself.'),
                        (string)__('For a matching host, it resolves `host.docker.internal` and treats a successful lookup as the container\'s host gateway. The result is cached for the rest of the request.'),
                        (string)__('If the gateway cannot be resolved, the call is left alone; it then fails or succeeds exactly as it would without this module installed.'),
                        (string)__('If the gateway is available, the plugin adds `CURLOPT_RESOLVE` for that host and port (port 80 for `http`, 443 for `https` when none is given in the URI), pointing it at the gateway address instead of whatever DNS or `/etc/hosts` would otherwise return. The calling module\'s own cURL options are kept.'),
                    ]],
                    ['type' => 'note', 'text' => (string)__('Only the address is pinned. The connection still negotiates TLS normally, and the certificate served by the target still has to match the requested hostname and chain to a trusted authority.')],
                ],
            ],
            [
                'id' => 'requirements',
                'title' => (string)__('Requirements'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('The bridge needs two things outside its own code to do anything at all. Without them it stays silently inert rather than failing loudly.')],
                    ['type' => 'table', 'head' => [(string)__('Requirement'), (string)__('What it needs'), (string)__('Why')], 'rows' => [
                        [(string)__('Host gateway mapping'), (string)__('`host.docker.internal:host-gateway` added to `extra_hosts` in `docker-compose.yml`.'), (string)__('Without it the gateway lookup fails, the plugin treats the gateway as unavailable, and every `.localhost` call keeps resolving to the container itself.')],
                        [(string)__('Trusted development CA'), (string)__('The mkcert root certificate installed in the image and registered with `update-ca-certificates`.'), (string)__('The plugin never turns off certificate verification, so the certificate served by the target still has to validate against a CA the container trusts.')],
                        [(string)__('Reserved TLD'), (string)__('Target hosts must end in `.localhost`, for example `api.example.localhost`.'), (string)__('Any other hostname, bare `localhost` included, is left untouched, by design.')],
                    ]],
                ],
            ],
            [
                'id' => 'safety',
                'title' => (string)__('Safety: staging only'),
                'blocks' => [
                    ['type' => 'warn', 'text' => (string)__('This module has no purpose outside a local or staging Docker setup, because `.localhost` cannot resolve to anything meaningful in production DNS. Disable it deliberately before deploying to a live environment.')],
                    ['type' => 'code', 'text' => 'php bin/magento module:disable SMCstylus_StagingBridge'],
                    ['type' => 'p', 'text' => (string)__('None of its actions are destructive or irreversible. It never writes to the database, never touches a file, and never changes what is sent in a request, only which IP address one hostname resolves to for a single outbound call. Disabling the module, or simply not mapping the host gateway, returns every call to Magento\'s ordinary resolution with nothing to clean up afterwards.')],
                    ['type' => 'p', 'text' => (string)__('It only affects Magento\'s own Curl client, `Magento\Framework\HTTP\Client\Curl`. Calls made through any other HTTP client in the codebase are not touched by this plugin.')],
                ],
            ],
            [
                'id' => 'trouble',
                'title' => (string)__('Troubleshooting'),
                'blocks' => [
                    ['type' => 'table', 'head' => [(string)__('Symptom'), (string)__('Cause and fix')], 'rows' => [
                        [(string)__('A call to a `.localhost` host times out or hits the wrong service'), (string)__('The host gateway is not mapped. Add `host.docker.internal:host-gateway` under `extra_hosts` in `docker-compose.yml`, then recreate the container; a running container does not pick up a new mapping until it restarts.')],
                        [(string)__('The call fails on certificate verification'), (string)__('The mkcert root CA is not trusted inside the image. The plugin only pins the address, it never disables certificate checking. Install the root certificate and run `update-ca-certificates`, then rebuild the image.')],
                        [(string)__('The plugin appears to do nothing'), (string)__('Confirm the target host ends in `.localhost`; any other host, bare `localhost` included, is left alone by design. Also confirm the module itself is enabled.')],
                        [(string)__('Changes to the plugin do not take effect after editing `di.xml`'), (string)__('Magento caches which plugins apply to a class in the configuration cache, and compiles them in production mode. Flush the configuration cache, or recompile in production mode, after touching `di.xml`.')],
                        [(string)__('A neighbouring service works from a browser but not from Magento'), (string)__('The browser resolves `.localhost` on the host machine, where it correctly points at loopback. Magento runs inside the container, where the same name means something else entirely; this mismatch is exactly what the bridge exists to work around for server-side calls.')],
                    ]],
                ],
            ],
        ];
    }
}
