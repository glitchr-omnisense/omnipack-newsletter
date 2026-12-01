<?php

namespace Base\Newsletter\Controller\Admin\Campaign;

use Base\Admin\Attribute\CrudAction;
use Base\Admin\Controller\AbstractCrudAction;
use Base\Newsletter\Controller\Admin\Crud\CampaignCrudController;
use Base\Newsletter\Entity\Campaign;
use Base\Newsletter\Entity\Subscriber;
use Base\Newsletter\Service\NewsletterMailer;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\Translation\TranslatorInterface;

/** The letter as the subscribers will get it, to the signed-in administrator. */
#[CrudAction('/{entityId}/test', crud: CampaignCrudController::class)]
final class Test extends AbstractCrudAction
{
    use TranslatesNewsletter;

    public function __construct(private readonly NewsletterMailer $mailer, private readonly TranslatorInterface $translator, #[Autowire('%kernel.enabled_locales%')] private readonly array $locales = [])
    {
    }

    public function __invoke(string $entityId): Response
    {
        /** @var Campaign $campaign */
        $campaign = $this->findEntity($entityId);
        $user = $this->getUser();
        $email = $user && method_exists($user, 'getEmail') ? $user->getEmail() : null;
        if (!$email) {
            $this->addFlash('danger', '@newsletter.admin.campaign.flash.no_email');

            return $this->redirectToIndex();
        }
        // An address that is no subscriber: its unsubscribe link leads nowhere, harmlessly.
        $this->mailer->campaign(new Subscriber($email, $campaign->getLocale() ?? ($this->locales ?: ['en'])[0], 'test'), $campaign, true);
        $this->addFlash('success', $this->trans('admin.campaign.flash.tested', ['email' => $email]));

        return $this->redirectToIndex();
    }
}
