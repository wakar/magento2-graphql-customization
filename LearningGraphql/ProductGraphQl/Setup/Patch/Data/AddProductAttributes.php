<?php
namespace LearningGraphql\ProductGraphQl\Setup\Patch\Data;

use Magento\Catalog\Model\Product;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

class AddProductAttributes implements DataPatchInterface
{
    /**
     * @var ModuleDataSetupInterface
     */
    private ModuleDataSetupInterface $moduleDataSetup;

    /**
     * @var EavSetupFactory
     */
    private EavSetupFactory $eavSetupFactory;

    /**
     * @param ModuleDataSetupInterface $moduleDataSetup
     * @param EavSetupFactory $eavSetupFactory
     */
    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        EavSetupFactory $eavSetupFactory
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->eavSetupFactory = $eavSetupFactory;
    }

    /**
     * {@inheritdoc}
     */
    public function apply()
    {
        $this->moduleDataSetup->getConnection()->startSetup();

        $eavSetup = $this->eavSetupFactory->create(['setup' => $this->moduleDataSetup]);
        $entityTypeId = $eavSetup->getEntityTypeId(Product::ENTITY);
        $attributeSetId = $eavSetup->getDefaultAttributeSetId($entityTypeId);
        $attributeGroupId = $eavSetup->getDefaultAttributeGroupId($entityTypeId, $attributeSetId);

        $attributes = [
            'warranty_info' => [
                'type' => 'varchar',
                'label' => 'Warranty Info',
                'input' => 'text',
                'required' => false,
                'visible' => true,
                'user_defined' => true,
                'used_in_product_listing' => true,
                'is_used_in_grid' => true,
                'sort_order' => 100,
                'global' => 
                    \Magento\Catalog\Model\ResourceModel\Eav\Attribute::SCOPE_STORE,
            ],
            'supplier_name' => [
                'type' => 'varchar',
                'label' => 'Supplier Name',
                'input' => 'text',
                'required' => false,
                'visible' => true,
                'user_defined' => true,
                'used_in_product_listing' => true,
                'is_used_in_grid' => true,
                'sort_order' => 110,
                'global' => 
                    \Magento\Catalog\Model\ResourceModel\Eav\Attribute::SCOPE_STORE,
            ],
        ];

        foreach ($attributes as $attributeCode => $attributeConfig) {
            $eavSetup->addAttribute(Product::ENTITY, $attributeCode, $attributeConfig);
            $eavSetup->addAttributeToSet(
                $entityTypeId,
                $attributeSetId,
                $attributeGroupId,
                $attributeCode
            );
        }

        $this->moduleDataSetup->getConnection()->endSetup();
    }

    /**
     * {@inheritdoc}
     */
    public static function getDependencies()
    {
        return [];
    }

    /**
     * {@inheritdoc}
     */
    public function getAliases()
    {
        return [];
    }
}
