<?php

declare(strict_types=1);

namespace MageSuite\StoreDomain\Model;

class StoreUrlMap
{
    public const STORE_URL_MAP_FLAG = 'store_url_map';

    protected ?array $storeUrlMap = null;

    protected bool $isFallbackApplied = false;

    public function __construct(
        protected \Magento\Framework\FlagManager $flagManager,
        protected \MageSuite\StoreDomain\Model\StoreProvider $storeProvider,
        protected \MageSuite\StoreDomain\Model\UrlParser $urlParser,
        protected \Magento\Framework\App\Request\Http $request,
        protected \Magento\Store\Model\GroupRepository $groupRepository,
        protected \Magento\Framework\Serialize\SerializerInterface $serializer
    ) {
    }

    public function resolve(): ?string
    {
        $httpHost = $this->request->getHttpHost();
        if ($httpHost) {
            return $this->getStoreCode($httpHost);
        }

        return null;
    }

    public function isStoreFallbackApplied(): bool
    {
        return $this->isFallbackApplied;
    }

    public function validateRequestedCode(?string $code): bool
    {
        if ($code === null) {
            return false;
        }

        $this->load();
        $httpHost = (string)$this->request->getHttpHost();

        foreach ($this->storeUrlMap as $url => $storeCode) {
            if (str_contains($url, sprintf('/%s/', $code))) {
                if ($httpHost && !str_starts_with($url, $httpHost)) {
                    continue;
                }

                return true;
            }
        }

        return false;
    }

    public function getStoreCode(string $domain): ?string
    {
        $this->load();
        $requestedCode = $this->urlParser->getCode();
        $defaultStoreCode = $this->storeUrlMap[$domain] ?? null;
        $this->isFallbackApplied = false;

        if (!$requestedCode) {
            $this->isFallbackApplied = true;
            return $defaultStoreCode;
        }

        $storeUrl = sprintf('%s/%s/', $domain, $requestedCode);
        $storeCode = $this->storeUrlMap[$storeUrl] ?? null;

        if (!$storeCode) {
            $storeCode = $defaultStoreCode;
            $this->isFallbackApplied = true;
        }

        return $storeCode;
    }

    public function load(bool $forceReload = false): self
    {
        if ($this->storeUrlMap !== null && !$forceReload) {
            return $this;
        }

        $domainMap = $this->flagManager->getFlagData(self::STORE_URL_MAP_FLAG);

        if ($domainMap && !$forceReload) {
            $this->storeUrlMap = $this->serializer->unserialize($domainMap);
            return $this;
        }

        $this->storeUrlMap = $this->build();

        return $this;
    }

    public function invalidate(): void
    {
        $this->flagManager->saveFlag(self::STORE_URL_MAP_FLAG, '');
    }

    protected function build(): array
    {
        $storeUrlMap = [];
        $stores = $this->storeProvider->getStores();

        foreach ($stores as $store) {
            $url = $this->urlParser->parse($store->getBaseUrl());
            $storeHost = $url->getHost();
            $storePath = $url->getPath() == '/' ? sprintf('/%s/', $store->getCode()) : $url->getPath();

            $storeUrl = $storeHost . $storePath;
            $storeUrlMap[$storeUrl] = $store->getCode();

            if (!isset($storeUrlMap[$storeHost])) {
                $website = $store->getWebsite();
                $storeUrlMap[$storeHost] = $this->groupRepository->get($website->getDefaultGroupId())->getDefaultStore()->getCode();
            }
        }

        $this->flagManager->saveFlag(self::STORE_URL_MAP_FLAG, $this->serializer->serialize($storeUrlMap));

        return $storeUrlMap;
    }
}
