<?php

/**
 * This file is part of ILIAS, a powerful learning management system
 * published by ILIAS open source e-Learning e.V.
 *
 * ILIAS is licensed with the GPL-3.0,
 * see https://www.gnu.org/licenses/gpl-3.0.en.html
 * You should have received a copy of said license along with the
 * source code, too.
 *
 * If this is not the case or you just want to try ILIAS, you'll find
 * us at:
 * https://www.ilias.de
 * https://github.com/ILIAS-eLearning
 *
 *********************************************************************/

declare(strict_types=1);

namespace ILIAS\MetaData\PresentationUtilities\Services;

use ILIAS\MetaData\PresentationUtilities\UtilitiesInterface;
use ILIAS\MetaData\PresentationUtilities\Utilities;
use ILIAS\DI\Container as GlobalContainer;

class Services
{
    protected UtilitiesInterface $utilities;

    public function __construct(
        protected GlobalContainer $dic
    ) {
    }

    public function utilities(): UtilitiesInterface
    {
        if (isset($this->utilities)) {
            return $this->utilities;
        }
        return $this->utilities = new Utilities(
            $this->dic->language(),
            $this->dic->user(),
            $this->dic->refinery()
        );
    }
}
