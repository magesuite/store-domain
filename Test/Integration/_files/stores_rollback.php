<?php

declare(strict_types=1);

/** @var \Magento\TestFramework\ObjectManager $objectManager */
$objectManager = \Magento\TestFramework\Helper\Bootstrap::getObjectManager();
$storeManager = $objectManager->create(\Magento\Store\Model\StoreManagerInterface::class);
$websiteRepository = $objectManager->create(\Magento\Store\Api\WebsiteRepositoryInterface::class);
$groupRepository = $objectManager->create(\Magento\Store\Api\GroupRepositoryInterface::class);

$storesToDelete = [
    'store1',
    'store2',
    'store3',
    'store4',
];

foreach ($storesToDelete as $storeCode) {
    $store = $storeManager->getStore($storeCode);
    $store->delete();
}

$website = $websiteRepository->get('test_website');
$website->delete();

$group = $groupRepository->get('test_group');
$group->delete();
