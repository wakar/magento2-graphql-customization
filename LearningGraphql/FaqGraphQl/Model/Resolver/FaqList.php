<?php
namespace LearningGraphql\FaqGraphQl\Model\Resolver;

use LearningGraphql\FaqGraphQl\Model\ResourceModel\Faq\CollectionFactory;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;

class FaqList implements ResolverInterface
{
    /**
     * @var CollectionFactory
     */
    private CollectionFactory $collectionFactory;

    /**
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(CollectionFactory $collectionFactory)
    {
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * @inheritdoc
     */
    public function resolve(
        Field $field,
        $context,
        ResolveInfo $info,
        array $value = null,
        array $args = null
    ) {
        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter('is_active', ['eq' => 1]);

        if (!empty($args['category'])) {
            $collection->addFieldToFilter('category', ['eq' => $args['category']]);
        }

        if (!empty($args['id'])) {
            $collection->addFieldToFilter('faq_id', ['eq' => $args['id']]);
        }

        $items = [];
        foreach ($collection as $faq) {
            $items[] = [
                'id' => (int)$faq->getId(),
                'question' => $faq->getData('question'),
                'answer' => $faq->getData('answer'),
                'category' => $faq->getData('category'),
            ];
        }

        return [
            'items' => $items,
            'total_count' => count($items)
        ];
    }
}
