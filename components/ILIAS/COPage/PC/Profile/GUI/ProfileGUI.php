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

use ILIAS\User\Profile\PersonalProfileGUI;
use ILIAS\COPage\PC\Definition\GUI\PageContentGUIInterface;
use ILIAS\Language\Language;
use ILIAS\HTTP\GlobalHttpState;
use ilToolbarGUI;
use ilCtrlInterface;
use ilGlobalTemplateInterface;
use ilPropertyFormGUI;
use ilRadioGroupInputGUI;
use ilRadioOption;

/**
 * Class ilPCProfileGUI
 * Handles user commands on personal data
 * @author Jörg Lützenkirchen <luetzenkirchen@leifos.com>
 */
class ProfileGUI implements PageContentGUIInterface
{
    protected ilToolbarGUI $toolbar;
    protected ilGlobalTemplateInterface $tpl;
    protected ilCtrlInterface $ctrl;

    public function __construct(
        protected Language $lng,
        protected GlobalHttpState $http,
        protected DOMAdapter $dom_adapter
    ) {
        global $DIC;

        $this->tpl = $DIC->ui()->mainTemplate();
        $this->ctrl = $DIC->ctrl();
        $this->toolbar = $DIC->toolbar();
    }

    public function hasInsertCommand(): bool
    {
        return true;
    }

    public function getInsertCommand(): string
    {
        return 'insert';
    }

    public function hasEditCommand(): bool
    {
        return true;
    }

    public function getEditCommand(): string
    {
        return 'edit';
    }

    public function executeCommand(): void
    {
        // get next class that processes or forwards current command
        $next_class = $this->ctrl->getNextClass($this);

        // get current command
        $cmd = $this->ctrl->getCmd();

        switch ($next_class) {
            default:
                switch ($cmd) {
                    case $this->getInsertCommand():
                        $this->insert();
                        break;

                    case $this->getEditCommand():
                        $this->edit();
                        break;

                    case 'create':
                        $this->create();
                        break;

                    case 'update':
                        $this->update();
                        break;
                }
                break;
        }
    }

    /**
     * Insert new personal data form.
     */
    public function insert(?ilPropertyFormGUI $a_form = null): void
    {
        $tpl = $this->tpl;

        $this->displayValidationError();

        if (!$a_form) {
            $a_form = $this->initForm(true);
        }
        $tpl->setContent($a_form->getHTML());
    }

    /**
     * Edit personal data form.
     */
    public function edit(?ilPropertyFormGUI $a_form = null): void
    {
        $tpl = $this->tpl;

        $this->displayValidationError();

        if (!$a_form) {
            $a_form = $this->initForm();
        }
        $tpl->setContent($a_form->getHTML());
    }

    /**
     * Init profile form
     */
    protected function initForm(bool $a_insert = false): ilPropertyFormGUI
    {
        $ilCtrl = $this->ctrl;
        $ilToolbar = $this->toolbar;

        $is_template = ($this->getPageConfig()->getEnablePCType("PlaceHolder"));

        if (!$is_template) {
            $ilToolbar->addButton(
                $this->lng->txt("cont_edit_personal_data"),
                $ilCtrl->getLinkTargetByClass("ildashboardgui", "jumptoprofile"),
                "profile"
            );

            $lng_suffix = "";
        } else {
            $lng_suffix = "_template";
        }

        $form = new ilPropertyFormGUI();
        $form->setFormAction($ilCtrl->getFormAction($this));
        if ($a_insert) {
            $form->setTitle($this->lng->txt("cont_insert_profile"));
        } else {
            $form->setTitle($this->lng->txt("cont_update_profile"));
        }

        $mode = new ilRadioGroupInputGUI($this->lng->txt("cont_profile_mode"), "mode");
        $form->addItem($mode);

        $mode_inherit = new ilRadioOption($this->lng->txt("cont_profile_mode_inherit"), "inherit");
        $mode_inherit->setInfo($this->lng->txt("cont_profile_mode" . $lng_suffix . "_inherit_info"));
        $mode->addOption($mode_inherit);

        $mode_manual = new ilRadioOption($this->lng->txt("cont_profile_mode_manual"), "manual");
        $mode_manual->setInfo($this->lng->txt("cont_profile_mode_manual_info"));
        $mode->addOption($mode_manual);

        $prefs = array();
        if ($a_insert) {
            $mode->setValue("inherit");
        } else {
            // TODO where to get the node from?
            $mode_value = $this->dom_adapter->getMode();
            $mode->setValue($mode_value);

            $prefs = array();
            if ($mode_value == "manual") {
                // TODO where to get the node from?
                foreach ($this->dom_adapter->getFields() as $name) {
                    $prefs["public_" . $name] = true;
                }
            }
        }

        $profile = new PersonalProfileGUI();
        $profile->showPublicProfileFields($form, $prefs, $mode_manual, $is_template);

        if ($a_insert) {
            $form->addCommandButton("create", $this->lng->txt("save"));
            $form->addCommandButton("cancelCreate", $this->lng->txt("cancel"));
        } else {
            $form->addCommandButton("update", $this->lng->txt("save"));
            $form->addCommandButton("cancelUpdate", $this->lng->txt("cancel"));
        }

        return $form;
    }

    /**
     * Gather field values
     */
    protected function getFieldsValues(): array
    {
        $fields = array();
        foreach ($this->http->request()->getParsedBody() as $name => $value) {
            if (substr($name, 0, 4) == "chk_") {
                if ($value) {
                    $fields[] = substr($name, 4);
                }
            }
        }
        return $fields;
    }

    /**
     * Create new personal data.
     */
    public function create(): void
    {
        $form = $this->initForm(true);
        if ($form->checkInput()) {
            // TODO where to get these IDs?
            $new_node = $this->dom_adapter->create($this->hier_id, $this->pc_id);
            $this->dom_adapter->setFields(
                $new_node,
                $form->getInput("mode"),
                $this->getFieldsValues()
            );
            // TODO also needs a service for the page?
            $this->updated = $this->pg_obj->update();
            if ($this->updated === true) {
                $this->ctrl->returnToParent($this, "jump" . $this->hier_id);
            }
        }

        $this->insert($form);
    }

    /**
     * Update personal data.
     */
    public function update(): void
    {
        $form = $this->initForm(true);
        if ($form->checkInput()) {
            $this->dom_adapter->setFields(
                // TODO where to get the node from?
                $form->getInput("mode"),
                $this->getFieldsValues()
            );
            $this->updated = $this->pg_obj->update();
            if ($this->updated === true) {
                $this->ctrl->returnToParent($this, "jump" . $this->hier_id);
            }
        }

        $this->pg_obj->addHierIDs();
        $this->edit($form);
    }
}
