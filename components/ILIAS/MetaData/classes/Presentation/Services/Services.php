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

namespace ILIAS\MetaData\Presentation\Services;

use ILIAS\MetaData\Presentation\DataInterface;
use ILIAS\MetaData\Presentation\ElementsInterface;
use ILIAS\DI\Container as GlobalContainer;
use ILIAS\MetaData\Presentation\Data;
use ILIAS\MetaData\Presentation\Elements;
use ILIAS\MetaData\DataHelper\Services\Services as DataHelperServices;
use ILIAS\MetaData\Vocabularies\Services\Services as VocabulariesServices;
use ILIAS\MetaData\PresentationUtilities\Services\Services as PresentationUtilitiesServices;

class Services
{
    protected DataInterface $data;
    protected ElementsInterface $elements;

    public function __construct(
        protected GlobalContainer $dic,
        protected DataHelperServices $data_helper_services,
        protected VocabulariesServices $vocabularies_services,
        protected PresentationUtilitiesServices $presentation_utilities_services
    ) {
    }

    public function data(): DataInterface
    {
        if (isset($this->data)) {
            return $this->data;
        }
        return $this->data = new Data(
            $this->presentation_utilities_services->utilities(),
            $this->data_helper_services->dataHelper(),
            $this->vocabularies_services->presentation()
        );
    }

    public function elements(): ElementsInterface
    {
        if (isset($this->elements)) {
            return $this->elements;
        }
        return $this->elements = new Elements(
            $this->presentation_utilities_services->utilities()
        );
    }
}
