<?php
namespace LearningGraphql\FaqGraphQl\Model\Resolver;

use LearningGraphql\FaqGraphQl\Model\FaqFactory;
use LearningGraphql\FaqGraphQl\Model\ResourceModel\Faq as FaqResource;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Exception\GraphQlNoSuchEntityException;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;

class UpdateFaq implements ResolverInterface
{
    /**
     * @var FaqFactory
     */
    private FaqFactory $faqFactory;

    /**
     * @var FaqResource
     */
    private FaqResource $faqResource;

    /**
     * @param FaqFactory $faqFactory
     * @param FaqResource $faqResource
     */
    public function __construct(FaqFactory $faqFactory, FaqResource $faqResource)
    {
        $this->faqFactory = $faqFactory;
        $this->faqResource = $faqResource;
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
        $id = $args['id'] ?? null;
        $input = $args['input'] ?? null;

        if (empty($id)) {
            throw new GraphQlNoSuchEntityException(__("FAQ id is required."));
        }

        $faq = $this->faqFactory->create();
        $this->faqResource->load($faq, $id);
        if (!$faq->getId()) {
            throw new GraphQlNoSuchEntityException(__("FAQ with id %1 does not exist.", $id));
        }

        if (!empty($input['question'])) {
            $faq->setData('question', $input['question']);
        }
        if (!empty($input['answer'])) {
            $faq->setData('answer', $input['answer']);
        }
        if (!empty($input['category'])) {
            $faq->setData('category', $input['category']);
        }
        if (isset($input['is_active'])) {
            $faq->setData('is_active', (int)$input['is_active']);
        }

        $this->faqResource->save($faq);

        return [
            'id' => (int)$faq->getId(),
            'question' => $faq->getData('question'),
            'answer' => $faq->getData('answer'),
            'category' => $faq->getData('category'),
        ];
    }
}
