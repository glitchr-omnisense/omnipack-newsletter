<?php

namespace Base\Newsletter\Controller\Admin\Campaign;

use Base\Admin\Attribute\CrudAction;
use Base\Admin\Controller\AbstractCrudAction;
use Base\Newsletter\Controller\Admin\Crud\CampaignCrudController;
use Base\Newsletter\Entity\Campaign;
use Base\Newsletter\Message\SendCampaignMessage;
use Base\Newsletter\Repository\SubscriberRepository;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

#[CrudAction('/{entityId}/send', crud: CampaignCrudController::class)]
final class Send extends AbstractCrudAction
{
    use TranslatesNewsletter;

    public function __construct(private readonly MessageBusInterface $bus, private readonly SubscriberRepository $subscribers, private readonly TranslatorInterface $translator)
    {
    }

    public function __invoke(string $entityId): Response
    {
        /** @var Campaign $campaign */
        $campaign = $this->findEntity($entityId);
        if (!$campaign->isDraft()) {
            $this->addFlash('danger', '@newsletter.admin.campaign.flash.not_draft');

            return $this->redirectToIndex();
        }
        $campaign->markSending();
        $this->unitOfWork()->flush();
        $this->bus->dispatch(new SendCampaignMessage($campaign->getId()));
        $this->addFlash('success', $this->trans('admin.campaign.flash.sending', ['count' => $this->subscribers->countConfirmed($campaign->getLocale())]));

        return $this->redirectToIndex();
    }
}
