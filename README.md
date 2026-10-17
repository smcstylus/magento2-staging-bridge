# SMCstylus StagingBridge (Magento 2)

Staging-only helper. It lets a Magento staging container reach the other local
services on the same machine — the API, the WordPress sites, the other apps —
which are all published under the reserved `.localhost` TLD.

## Why it exists

Inside a container, glibc answers **every** `.localhost` name with loopback
*before* `/etc/hosts` or DNS are consulted. A container therefore calls itself
instead of the neighbour it asked for. Verified here, not assumed:

| Lookup inside the container | Result |
| --- | --- |
| `api.example.localhost` (with an `/etc/hosts` entry pointing elsewhere) | `::1` |
| `api-test.example` (same `/etc/hosts` IP, different TLD) | the real IP |
| any invented `*.localhost` | `::1` |

So `extra_hosts`, a Docker network alias and the embedded resolver are all
powerless. Pinning the address at the HTTP client level is the only way
through, which is what this module does — the same approach the WordPress
stack on this machine already uses.

## What it does

A plugin on `Magento\Framework\HTTP\Client\Curl` adds `CURLOPT_RESOLVE` for
`*.localhost` hosts, pointing them at the container's host gateway. It adds the
option next to the caller's own, never replacing them. Any module calling a
neighbouring local service benefits without knowing this exists. Bare
`localhost` is left alone: inside the container it means the container itself.

## What it deliberately does not do

**It never weakens TLS.** Only the address is pinned: the certificate must
still match the requested hostname and chain to a trusted authority. Local
certificates are signed by a private root (mkcert), so that root has to be
installed in the image.

It is also inert outside this setup: it acts only on the reserved `.localhost`
TLD, which cannot exist in production, and only when a host gateway is mapped
into the container.

## Requirements

`docker-compose.yml` must map the gateway:

```yaml
extra_hosts:
  - "host.docker.internal:host-gateway"
```

And the development CA must be trusted in the image:

```dockerfile
COPY certs/mkcert-rootCA.crt /usr/local/share/ca-certificates/mkcert-rootCA.crt
RUN update-ca-certificates
```

## On live

Disable it. Nothing that does nothing in production should run in production.

```bash
php bin/magento module:disable SMCstylus_StagingBridge
```

## Admin

`SMCstylus Tools → Staging Bridge → Help / About` explain the setup and its
requirements. Admin texts ship in English, Romanian, French, German and Italian.
