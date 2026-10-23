<div align="center">

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="media/readme/logo-light.svg">
  <img src="media/readme/logo.svg" alt="SMCstylus" width="72">
</picture>

# Staging Bridge

**Let a Magento staging container reach the other local services published under `.localhost` — without weakening TLS.**

[![Magento](https://img.shields.io/badge/Magento-2.4.5%20–%202.4.6--p15-EE672F?logo=magento&logoColor=white)](#requirements)
[![PHP](https://img.shields.io/badge/PHP-8.1%20–%208.2-777BB4?logo=php&logoColor=white)](#requirements)
[![License: MIT](https://img.shields.io/badge/License-MIT-2ea44f)](LICENSE)
![Languages](https://img.shields.io/badge/i18n-en%20·%20ro%20·%20fr%20·%20de%20·%20it-0a7bbb)
[![Staging only](https://img.shields.io/badge/scope-staging%20only-d97706)](#on-live)

[Why](#why) · [What it does](#what-it-does) · [Requirements](#requirements) · [On live](#on-live) · [Documentation](https://github.com/smcstylus/magento2-staging-bridge#readme)

</div>

---

## Why

On a development machine every local service — an API, a WordPress site, other apps — is often
published under the reserved `.localhost` TLD. Inside a container, glibc answers **every**
`.localhost` name with loopback *before* `/etc/hosts` or DNS are consulted, so the container
calls itself instead of the neighbour it asked for:

| Lookup inside the container | Result |
| --- | --- |
| `api.example.localhost` (with an `/etc/hosts` entry pointing elsewhere) | `::1` |
| `api-test.example` (same `/etc/hosts` IP, different TLD) | the real IP |
| any invented `*.localhost` | `::1` |

`extra_hosts`, a Docker network alias and the embedded resolver are all powerless. Pinning the
address at the HTTP client level is the only way through — and that is what this module does.

## What it does

<table>
<tr>
<td width="33%" valign="top">

### 📌 Pins the address
A plugin on `Magento\Framework\HTTP\Client\Curl` adds `CURLOPT_RESOLVE` for `*.localhost`
hosts, pointing them at the container's host gateway.

</td>
<td width="33%" valign="top">

### 🤝 Next to yours
It adds the option beside the caller's own cURL options, never replacing them. Every module
benefits without knowing it exists.

</td>
<td width="33%" valign="top">

### 🔒 TLS untouched
Only the address is pinned: the certificate must still match the hostname and chain to a
trusted authority.

</td>
</tr>
<tr>
<td valign="top">

### 🏠 `localhost` left alone
Bare `localhost` keeps meaning the container itself.

</td>
<td valign="top">

### 💤 Inert elsewhere
It acts only on `.localhost`, which cannot exist in production, and only when a host gateway
is mapped.

</td>
<td valign="top">

### 🧹 Nothing to clean up
It never writes to the database or a file, and never changes what a request sends.

</td>
</tr>
</table>

## Requirements

- Magento Open Source 2.4.5 – 2.4.6-p15
- PHP 8.1 – 8.2
- [SMCstylus_MainCore](https://github.com/smcstylus/magento2-main-core) >= 1.8.4

`docker-compose.yml` must map the host gateway:

```yaml
extra_hosts:
  - "host.docker.internal:host-gateway"
```

And the development CA must be trusted in the image (local certificates are usually signed by
a private root such as mkcert):

```dockerfile
COPY certs/mkcert-rootCA.crt /usr/local/share/ca-certificates/mkcert-rootCA.crt
RUN update-ca-certificates
```

## Install

```bash
bin/magento module:enable SMCstylus_StagingBridge
bin/magento setup:upgrade
bin/magento cache:flush
```

## On live

> [!WARNING]
> Disable it. Nothing that does nothing in production should run in production.

```bash
php bin/magento module:disable SMCstylus_StagingBridge
```

## Screenshots

Click the screenshot to view it at full size.

<a href="media/readme/help.png"><img src="media/readme/help.png" alt="Staging Bridge Help page" width="900"></a>

<sub>**SMCstylus Tools → Staging Bridge → Help** explains the setup, its requirements and troubleshooting. Admin texts in English, Romanian, French, German and Italian.</sub>

## Links

- [Repository](https://github.com/smcstylus/magento2-staging-bridge)
- [Documentation](https://github.com/smcstylus/magento2-staging-bridge#readme)
- [Changelog](https://github.com/smcstylus/magento2-staging-bridge/blob/main/CHANGELOG.md)

## License

[MIT](LICENSE) © Mihai Calin Simion · [simion.mihai.calin@gmail.com](mailto:simion.mihai.calin@gmail.com) · [smcstylus.com](https://smcstylus.com) · [github.com/smcstylus](https://github.com/smcstylus)
