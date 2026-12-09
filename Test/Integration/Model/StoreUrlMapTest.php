<?php

declare(strict_types=1);

namespace MageSuite\StoreDomain\Test\Integration\Model;

class StoreUrlMapTest extends \PHPUnit\Framework\TestCase
{
    protected ?\MageSuite\StoreDomain\Model\StoreUrlMap $storeUrlMap;
    protected ?\Magento\Framework\FlagManager $flagManager;
    protected ?\Magento\Framework\Serialize\SerializerInterface $serializer;
    protected ?\Magento\Framework\App\Request\Http $request;
    protected ?\MageSuite\StoreDomain\Model\UrlParser $urlParser;
    protected ?\Magento\TestFramework\Request $requestMock;

    protected function setUp(): void
    {
        $objectManager = \Magento\TestFramework\Helper\Bootstrap::getObjectManager();
        $this->request = $objectManager->create(\Magento\Framework\App\Request\Http::class);
        $this->urlParser = $objectManager->create(\MageSuite\StoreDomain\Model\UrlParser::class, [
            'request' => $this->request
        ]);
        $objectManager->addSharedInstance($this->urlParser, \MageSuite\StoreDomain\Model\UrlParser::class, true);
        $this->requestMock = $this->createPartialMock(\Magento\TestFramework\Request::class, ['getHttpHost', 'getServer']);
        $this->requestMock->method('getServer')->willReturn(null);
        $objectManager->addSharedInstance($this->requestMock, \Magento\TestFramework\Request::class, true);

        $this->storeUrlMap = $objectManager->create(\MageSuite\StoreDomain\Model\StoreUrlMap::class);
        $this->flagManager = $objectManager->create(\Magento\Framework\FlagManager::class);
        $this->serializer = $objectManager->create(\Magento\Framework\Serialize\SerializerInterface::class);
    }

    /**
     * @magentoDbIsolation enabled
     * @magentoAppIsolation enabled
     * @magentoDataFixture MageSuite_StoreDomain::Test/Integration/_files/stores.php
     * @magentoConfigFixture default_store web/unsecure/base_link_url http://example.com/en/
     * @magentoConfigFixture store1_store web/unsecure/base_link_url https://example.com/de/
     * @magentoConfigFixture store2_store web/unsecure/base_link_url https://otherstore.com/en/
     * @magentoConfigFixture store4_store web/unsecure/base_link_url https://otherstore.com/de/
     */
    public function testItBuildUpStoreUrlMapProperly(): void
    {
        $flagData = $this->flagManager->getFlagData(\MageSuite\StoreDomain\Model\StoreUrlMap::STORE_URL_MAP_FLAG);
        $this->assertNull($flagData);

        $this->storeUrlMap->load();

        $flagData = $this->flagManager->getFlagData(\MageSuite\StoreDomain\Model\StoreUrlMap::STORE_URL_MAP_FLAG);
        $this->assertNotEmpty($flagData);
        $flagData = $this->serializer->unserialize($flagData);

        $this->assertEquals([
            'example.com/en/' => 'default',
            'example.com' => 'default',
            'example.com/de/' => 'store1',
            'otherstore.com/en/' => 'store2',
            'otherstore.com' => 'store2',
            'otherstore.com/de/' => 'store4'
        ], $flagData);
    }

    /**
     * @magentoDbIsolation enabled
     * @magentoAppIsolation enabled
     * @magentoDataFixture MageSuite_StoreDomain::Test/Integration/_files/stores.php
     * @magentoConfigFixture default_store web/unsecure/base_link_url http://example.com/en/
     * @magentoConfigFixture store1_store web/unsecure/base_link_url http://example.com/de/
     * @magentoConfigFixture store2_store web/unsecure/base_link_url http://otherstore.com/en/
     * @magentoConfigFixture store4_store web/unsecure/base_link_url http://otherstore.com/de/
     * @dataProvider storeUrlDataProvider
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('storeUrlDataProvider')]
    public function testItResolvesStoreCodeProperly(string $url, ?string $expectedStoreCode): void
    {
        $urlParts = $this->urlParser->parse($url);
        $this->request->setRequestUri($url);
        $this->request->setBaseUrl($urlParts->getScheme() . '://' . $urlParts->getHost());
        $this->requestMock->method('getHttpHost')->willReturn($urlParts->getHost());
        $storeCode = $this->storeUrlMap->resolve();

        $this->assertEquals($expectedStoreCode, $storeCode);
    }

    public static function storeUrlDataProvider(): array
    {
        return [
            [
                'http://localhost/',
                null,
            ],
            [
                'http://example.com/',
                'default'
            ],
            [
                'http://example.com/with/some-additional/path',
                'default'
            ],
            [
                'http://example.com/en/',
                'default'
            ],
            [
                'http://example.com/de/',
                'store1'
            ],
            [
                'http://example.com/de/with/some-additional/path',
                'store1'
            ],
            [
                'http://otherstore.com/en/',
                'store2'
            ],
            [
                'http://otherstore.com/de/',
                'store4'
            ],
            [
                'http://otherstore.com/',
                'store2'
            ]
        ];
    }

    protected function tearDown(): void
    {
        $this->flagManager->deleteFlag(\MageSuite\StoreDomain\Model\StoreUrlMap::STORE_URL_MAP_FLAG);
    }
}
