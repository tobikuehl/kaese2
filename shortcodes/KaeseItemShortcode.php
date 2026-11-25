<?php
namespace Grav\Plugin\Shortcodes;

use Thunder\Shortcode\Shortcode\ShortcodeInterface;

class KaeseItemShortcode extends Shortcode
{
    public function init(): void
    {
        $this->shortcode->getHandlers()->add('kaese-item', function (ShortcodeInterface $sc) {
            return '<div class="kaese-box-item">' . $sc->getContent() . '</div>';
        });
    }
}
