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

namespace ILIAS\COPage\PC\Profile\GUI;

use ilObjUser;
use DOMNode;
use ILIAS\COPage\Dom\DomUtil;

// TODO I think there should be another layer between components and the dom
//  maybe not at this stage?
class DOMAdapter
{
    public function __construct(
        protected ilObjUser $user,
        protected DomUtil $dom_util
    ) {
    }

    public function create(
        string $hier_id,
        string $pc_id
    ): DOMNode {
        return $this->createInitialChildNode($hier_id, $pc_id, "Profile");
    }

    public function setFields(
        DOMNode $node,
        string $mode,
        ?array $fields = null
    ): void {
        $child = $node->firstChild;
        if ($child === null) {
            return;
        }

        $child->setAttribute("Mode", $mode);
        $child->setAttribute("User", $this->user->getId());

        // remove all children first
        $this->dom_util->deleteAllChilds($node);

        if ($mode === "manual") {
            foreach ($fields as $field) {
                $field_node = $child->ownerDocument->createElement("ProfileField");
                $field_node = $child->appendChild($field_node);
                $field_node->setAttribute("Name", $field);
            }
        }
    }

    public function getMode(DOMNode $node): string
    {
        if ($child = $node->firstChild) {
            return $child->getAttribute("Mode");
        }
        return "";
    }

    /**
     * Get profile settings
     */
    public function getFields(DOMNode $node): array
    {
        $res = [];
        if ($child = $node->firstChild) {
            foreach ($child->childNodes as $child) {
                $res[] = $child->getAttribute("Name");
            }
        }
        return $res;
    }
}
