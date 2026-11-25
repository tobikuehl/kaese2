<?php
namespace Grav\Plugin\Shortcodes;

use Thunder\Shortcode\Shortcode\ShortcodeInterface;

class IconShortcode extends Shortcode
{
    public function init(): void
    {
        $this->shortcode->getHandlers()->add('icon', function (ShortcodeInterface $sc) {
            $name = $sc->getParameter('name', $sc->getBbCode());
            $style = $sc->getParameter('style', 'solid'); // Standard: fa-solid, optional z.B. style="brands"
            if (!$name) {
                return '';
            }
            $safeStyle = htmlspecialchars($style, ENT_QUOTES, 'UTF-8');
            $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
            return '<i class="fa-' . $safeStyle . ' fa-' . $safeName . '" aria-hidden="true"></i>';
        });
    }
}
