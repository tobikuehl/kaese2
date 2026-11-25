<?php
namespace Grav\Plugin\Shortcodes;

use Thunder\Shortcode\Shortcode\ShortcodeInterface;

class KaeseBoxShortcode extends Shortcode
{
    public function init(): void
    {
        $this->shortcode->getHandlers()->add('kaese-box', function (ShortcodeInterface $sc) {
            $layout = $sc->getParameter('layout');
            $attr = $layout ? ' data-layout="' . htmlspecialchars($layout, ENT_QUOTES, 'UTF-8') . '"' : '';
            return '<div class="kaese-box"' . $attr . '>' . $sc->getContent() . '</div>';
        });
    }
}
