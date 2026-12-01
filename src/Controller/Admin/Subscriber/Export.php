<?php

namespace Base\Newsletter\Controller\Admin\Subscriber;

use Base\Admin\Attribute\CrudAction;
use Base\Admin\Controller\AbstractCrudAction;
use Base\Newsletter\Controller\Admin\Crud\SubscriberCrudController;
use Base\Newsletter\Repository\SubscriberRepository;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** The confirmed addresses still on the list, as a CSV: e-mail, language, since, source. */
#[CrudAction('/export', methods: ['GET'], crud: SubscriberCrudController::class)]
final class Export extends AbstractCrudAction
{
    public function __construct(private readonly SubscriberRepository $subscribers)
    {
    }

    public function __invoke(): Response
    {
        $subscribers = $this->subscribers->findConfirmed();
        $response = new StreamedResponse(function () use ($subscribers) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['email', 'locale', 'confirmed_at', 'source'], ',', '"', '');
            foreach ($subscribers as $subscriber) {
                fputcsv($out, [$subscriber->getEmail(), $subscriber->getLocale(), $subscriber->getConfirmedAt()?->format('Y-m-d H:i:s'), $subscriber->getSource()], ',', '"', '');
            }
            fclose($out);
        });
        $response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $response->headers->set('Content-Disposition', sprintf('attachment; filename="newsletter-%s.csv"', date('Y-m-d')));

        return $response;
    }
}
