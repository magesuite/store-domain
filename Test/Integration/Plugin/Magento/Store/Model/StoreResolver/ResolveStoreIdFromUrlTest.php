<?php

declare(strict_types=1);

namespace MageSuite\StoreDomain\Test\Integration\Plugin\Magento\Store\Model\StoreResolver;

class ResolveStoreIdFromUrlTest extends \Magento\TestFramework\TestCase\AbstractController
{
    protected ?\Magento\Store\Model\StoreManagerInterface $storeManager;
    protected ?\Magento\Framework\FlagManager $flagManager;
    protected ?\MageSuite\StoreDomain\Model\UrlParser $urlParser;
    protected ?\Magento\Framework\Event\Manager $eventManager;

    protected function setUp(): void
    {
        parent::setUp();
        $this->storeManager = $this->_objectManager->create(\Magento\Store\Model\StoreManagerInterface::class);
        $this->flagManager = $this->_objectManager->create(\Magento\Framework\FlagManager::class);
        $this->urlParser = $this->_objectManager->create(\MageSuite\StoreDomain\Model\UrlParser::class);
        $this->eventManager = $this->_objectManager->create(\Magento\Framework\Event\Manager::class);
    }

    /**
     * @magentoDbIsolation enabled
     * @magentoAppIsolation enabled
     * @magentoAppArea frontend
     * @magentoDataFixture MageSuite_StoreDomain::Test/Integration/_files/stores.php
     * @magentoConfigFixture default_store web/unsecure/base_link_url http://localhost/
     * @magentoConfigFixture store1_store web/unsecure/base_link_url http://localhost/en/
     * @magentoConfigFixture store2_store web/unsecure/base_link_url http://localhost/de/
     * @magentoConfigFixture store4_store web/unsecure/base_link_url http://localhost/gb/
     * @magentoConfigFixture default/web/url/resolve_store_by_url 1
     * @magentoConfigFixture default_store web/seo/use_rewrites 1
     * @magentoConfigFixture store1_store web/seo/use_rewrites 1
     * @magentoConfigFixture store2_store web/seo/use_rewrites 1
     * @magentoConfigFixture store4_store web/seo/use_rewrites 1
     *
     * @dataProvider storeUrlDataProvider
     */
    public function testItResolvesStoreCorrectly(string $storeUrl, string $expectedStoreCode, ?string $storeParamValue = null): void
    {
        $urlParts = $this->urlParser->parse($storeUrl);
        $this->getRequest()->setBaseUrl($urlParts->getScheme() . '://' . $urlParts->getHost());
        $this->eventManager->dispatch('adminhtml_cache_flush_system');
        $this->storeManager->setCurrentStore(null);
        $this->storeManager->setCurrentStore(null); //reset twice to make sure that current store is null (first reset reloads config fixtures and sets current store to default)
        $this->getRequest()->setParam(\Magento\Store\Model\StoreManagerInterface::PARAM_NAME, null);

        $this->dispatch($storeUrl);
        $context = $this->_objectManager->get(\Magento\Framework\App\Http\Context::class);
        $contextStore = $context->getValue(\Magento\Store\Model\StoreManagerInterface::CONTEXT_STORE);
        $store = $this->storeManager->getStore();
        $this->assertEquals($expectedStoreCode, $store->getCode());
        $this->assertEquals($storeParamValue, $this->getRequest()->getParam(\Magento\Store\Model\StoreManagerInterface::PARAM_NAME));
        $this->assertEquals($storeParamValue ?: $expectedStoreCode, $contextStore);
    }

    protected function storeUrlDataProvider(): array
    {
        return [
            ['http://localhost/en/?___store=default', 'store1', 'default'],
            ['http://localhost/', 'default'],
            ['http://localhost/?___store=store1', 'store1', 'store1'],
            ['http://localhost/path', 'default'],
            ['http://localhost/en/', 'store1'],
            ['http://localhost/en', 'store1'],
            ['http://localhost/en/path', 'store1'],
            ['http://localhost/de/', 'store2'],
            ['http://localhost/de', 'store2'],
            ['http://localhost/de/path', 'store2'],
            ['http://localhost/gb/', 'store4'],
            ['http://localhost/gb', 'store4'],
            ['http://localhost/gb/path', 'store4'],
        ];
    }

    protected function tearDown(): void
    {
        $this->flagManager->deleteFlag(\MageSuite\StoreDomain\Model\StoreUrlMap::STORE_URL_MAP_FLAG);
        parent::tearDown();
    }
}
