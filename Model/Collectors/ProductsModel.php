<?php

/*
 * MagePulse
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the MagePulse Proprietary EULA
 * that is bundled with this package in the file LICENSE.
 * It is also available through the world-wide-web at this URL:
 * https://magepulse.com/legal/magento-license/
 *
 * @category    MagePulse
 * @package     MagePulse_Products
 * @copyright   Copyright (c) MagePulse (https://magepulse.com)
 * @license     https://magepulse.com/legal/magento-license/  MagePulse Proprietary EULA
 *
 */

declare(strict_types=1);

namespace MagePulse\Products\Model\Collectors;

use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\Framework\App\ResourceConnection;
use MagePulse\Collector\Model\Collectors\CollectorInterface;

class ProductsModel implements CollectorInterface
{
    public function __construct(
        private readonly ProductCollectionFactory $productCollectionFactory,
        private readonly CategoryCollectionFactory $categoryCollectionFactory,
        private readonly ResourceConnection $resourceConnection
    ) {
    }

    public function getData(): array
    {
        return [
            'total_enabled'        => $this->getCountByStatus(Status::STATUS_ENABLED),
            'total_disabled'       => $this->getCountByStatus(Status::STATUS_DISABLED),
            'by_type'              => $this->getCountByType(),
            'out_of_stock'         => $this->getOutOfStockCount(),
            'total_categories'     => $this->getTotalCategories(),
            'visible_in_catalogue' => $this->getVisibleInCatalogueCount(),
        ];
    }

    private function getCountByStatus(int $status): int
    {
        $collection = $this->productCollectionFactory->create();
        $collection->addAttributeToFilter('status', $status);
        return (int) $collection->getSize();
    }

    private function getCountByType(): array
    {
        $collection = $this->productCollectionFactory->create();
        $collection->getSelect()
            ->reset(\Zend_Db_Select::COLUMNS)
            ->columns(['type_id', 'count' => 'COUNT(*)'])
            ->group('type_id');

        $result = [];
        foreach ($collection->getConnection()->fetchAll($collection->getSelect()) as $row) {
            $result[$row['type_id']] = (int) $row['count'];
        }
        return $result;
    }

    private function getOutOfStockCount(): int
    {
        $connection = $this->resourceConnection->getConnection();
        $table = $this->resourceConnection->getTableName('cataloginventory_stock_item');
        $select = $connection->select()
            ->from($table, ['COUNT(*)'])
            ->where('is_in_stock = ?', 0)
            ->where('manage_stock = ?', 1);
        return (int) $connection->fetchOne($select);
    }

    private function getTotalCategories(): int
    {
        $collection = $this->categoryCollectionFactory->create();
        $collection->addFieldToFilter('level', ['gt' => 1]);
        return (int) $collection->getSize();
    }

    private function getVisibleInCatalogueCount(): int
    {
        $collection = $this->productCollectionFactory->create();
        $collection->addAttributeToFilter('visibility', [
            'in' => [
                Visibility::VISIBILITY_IN_CATALOG,
                Visibility::VISIBILITY_BOTH,
            ]
        ]);
        return (int) $collection->getSize();
    }
}
