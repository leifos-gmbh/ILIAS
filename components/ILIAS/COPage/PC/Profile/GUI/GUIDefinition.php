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

namespace ILIAS\COPage\PC\Profile\GUI;

use ILIAS\COPage\Editor\Components\PageComponentEditor;
use ILIAS\COPage\PC\Definition\GUI\GUIDefinitionInterface;
use ILIAS\COPage\PC\Definition\GUI\PageContentGUIInterface;
use ILIAS\Language\Language;

class GUIDefinition implements GUIDefinitionInterface
{
    public function __construct(
        protected Language $lng
    ) {
    }

    public function presentableInsertActionLabel(): string
    {
        $this->lng->loadLanguageModule('content');
        return $this->lng->txt('cont_ed_insert_prof');
    }

    public function pageContentGUI(): PageContentGUIInterface
    {

    }

    public function editor(): ?PageComponentEditor
    {
        return null;
    }
}
