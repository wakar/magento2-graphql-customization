<?php
namespace LearningGraphql\FaqGraphQl\Model\Resolver;

use LearningGraphql\FaqGraphQl\Model\FaqFactory;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Exception\GraphQlInputException;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;

class CreateFaq implements ResolverInterface
{
    /**
     * @var FaqFactory
     */
    private FaqFactory $faqFactory;

    /**
     * @param FaqFactory $faqFactory
     */
    public function __construct(FaqFactory $faqFactory)
    {
        $this->faqFactory = $faqFactory;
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
        $input = $args['input'] ?? null;
        if (empty($input) || !is_array($input)) {
            throw new GraphQlInputException(__("Input data is required."));
        }

        $faq = $this->faqFactory->create();
        $faq->setData('question', $input['question'] ?? '');
        $faq->setData('answer', $input['answer'] ?? '');
        $faq->setData('category', $input['category'] ?? '');
        $faq->setData('is_active', isset($input['is_active']) ? (int)$input['is_active'] : 1);
        $faq->save();

        return [
            'id' => (int)$faq->getId(),
            'question' => $faq->getData('question'),
            'answer' => $faq->getData('answer'),
            'category' => $faq->getData('category'),
        ];
    }
}
