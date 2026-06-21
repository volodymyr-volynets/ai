<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Model;

use Object\ActiveRecord;

class ToolsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Tools::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ai_tool_tenant_id','ai_tool_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ai_tool_tenant_id = null {
        get => $this->ai_tool_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ai_tool_tenant_id', $value);
            $this->ai_tool_tenant_id = $value;
        }
    }

    /**
     * Code
     *
     *
     *
     * {domain{code255}}
     *
     * @var string|null Domain: code255 Type: varchar
     */
    public string|null $ai_tool_code = null {
        get => $this->ai_tool_code;
        set {
            $this->setFullPkAndFilledColumn('ai_tool_code', $value);
            $this->ai_tool_code = $value;
        }
    }

    /**
     * Name
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $ai_tool_name = null {
        get => $this->ai_tool_name;
        set {
            $this->setFullPkAndFilledColumn('ai_tool_name', $value);
            $this->ai_tool_name = $value;
        }
    }

    /**
     * Description
     *
     *
     *
     * {domain{description}}
     *
     * @var string|null Domain: description Type: varchar
     */
    public string|null $ai_tool_description = null {
        get => $this->ai_tool_description;
        set {
            $this->setFullPkAndFilledColumn('ai_tool_description', $value);
            $this->ai_tool_description = $value;
        }
    }

    /**
     * Model (Tool)
     *
     *
     *
     * {domain{model}}
     *
     * @var string|null Domain: model Type: varchar
     */
    public string|null $ai_tool_tool_model = null {
        get => $this->ai_tool_tool_model;
        set {
            $this->setFullPkAndFilledColumn('ai_tool_tool_model', $value);
            $this->ai_tool_tool_model = $value;
        }
    }

    /**
     * Name (Tool)
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $ai_tool_tool_name = null {
        get => $this->ai_tool_tool_name;
        set {
            $this->setFullPkAndFilledColumn('ai_tool_tool_name', $value);
            $this->ai_tool_tool_name = $value;
        }
    }

    /**
     * Is RAG
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $ai_tool_is_rag = 0 {
        get => $this->ai_tool_is_rag;
        set {
            $this->setFullPkAndFilledColumn('ai_tool_is_rag', $value);
            $this->ai_tool_is_rag = $value;
        }
    }

    /**
     * Is Form
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $ai_tool_is_form = 0 {
        get => $this->ai_tool_is_form;
        set {
            $this->setFullPkAndFilledColumn('ai_tool_is_form', $value);
            $this->ai_tool_is_form = $value;
        }
    }

    /**
     * Form Settings (JSON)
     *
     *
     *
     *
     *
     * @var mixed Type: json
     */
    public mixed $ai_tool_form_settings_json = null {
        get => $this->ai_tool_form_settings_json;
        set {
            $this->setFullPkAndFilledColumn('ai_tool_form_settings_json', $value);
            $this->ai_tool_form_settings_json = $value;
        }
    }

    /**
     * Inactive
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $ai_tool_inactive = 0 {
        get => $this->ai_tool_inactive;
        set {
            $this->setFullPkAndFilledColumn('ai_tool_inactive', $value);
            $this->ai_tool_inactive = $value;
        }
    }
}
