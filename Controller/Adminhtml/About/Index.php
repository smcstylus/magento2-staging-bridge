<?php
/**
 * SMCstylus_StagingBridge – About Controller.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-staging-bridge
 */

declare(strict_types=1);

namespace SMCstylus\StagingBridge\Controller\Adminhtml\About;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    public const ADMIN_RESOURCE = 'SMCstylus_StagingBridge::about';

    /**
     * @var PageFactory
     */
    private PageFactory $resultPageFactory;

    /**
     * === SECTION: Constructor
     */
    public function __construct(Context $context, PageFactory $resultPageFactory)
    {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
    }

    /**
     * === SECTION: Execute
     */
    public function execute()
    {
        $page = $this->resultPageFactory->create();
        $page->setActiveMenu('SMCstylus_StagingBridge::about');
        $page->getConfig()->getTitle()->prepend(__('SMCstylus Staging Bridge - About'));

        return $page;
    }
}
