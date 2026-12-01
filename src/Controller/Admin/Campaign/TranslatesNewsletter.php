<?php

namespace Base\Newsletter\Controller\Admin\Campaign;


/**
 * A text of the newsletter's domain, in the translator's language (an action's $translator).
 */
trait TranslatesNewsletter
{
    private function trans(string $key, array $parameters): string
    {
        return $this->translator->trans($key, $parameters, 'newsletter');
    }
}
