<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Model\Agent;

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
    public array $object_table_pk = ['ai_agnttool_tenant_id','ai_agnttool_ai_agent_code','ai_agnttool_ai_tool_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ai_agnttool_tenant_id = null {
        get => $this->ai_agnttool_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ai_agnttool_tenant_id', $value);
            $this->ai_agnttool_tenant_id = $value;
        }
    }

    /**
     * Agent Code
     *
     *
     *
     * {domain{code255}}
     *
     * @var string|null Domain: code255 Type: varchar
     */
    public string|null $ai_agnttool_ai_agent_code = null {
        get => $this->ai_agnttool_ai_agent_code;
        set {
            $this->setFullPkAndFilledColumn('ai_agnttool_ai_agent_code', $value);
            $this->ai_agnttool_ai_agent_code = $value;
        }
    }

    /**
     * Tool Code
     *
     *
     *
     * {domain{code255}}
     *
     * @var string|null Domain: code255 Type: varchar
     */
    public string|null $ai_agnttool_ai_tool_code = null {
        get => $this->ai_agnttool_ai_tool_code;
        set {
            $this->setFullPkAndFilledColumn('ai_agnttool_ai_tool_code', $value);
            $this->ai_agnttool_ai_tool_code = $value;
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
    public int|null $ai_agnttool_inactive = 0 {
        get => $this->ai_agnttool_inactive;
        set {
            $this->setFullPkAndFilledColumn('ai_agnttool_inactive', $value);
            $this->ai_agnttool_inactive = $value;
        }
    }

    /**
     * Inserted Datetime
     *
     *
     *
     *
     *
     * @var string|null Type: timestamp
     */
    public string|null $ai_agnttool_inserted_timestamp = null {
        get => $this->ai_agnttool_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ai_agnttool_inserted_timestamp', $value);
            $this->ai_agnttool_inserted_timestamp = $value;
        }
    }

    /**
     * Inserted User #
     *
     *
     *
     * {domain{user_id}}
     *
     * @var int|null Domain: user_id Type: bigint
     */
    public int|null $ai_agnttool_inserted_user_id = null {
        get => $this->ai_agnttool_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('ai_agnttool_inserted_user_id', $value);
            $this->ai_agnttool_inserted_user_id = $value;
        }
    }

    /**
     * Updated Datetime
     *
     *
     *
     *
     *
     * @var string|null Type: timestamp
     */
    public string|null $ai_agnttool_updated_timestamp = null {
        get => $this->ai_agnttool_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ai_agnttool_updated_timestamp', $value);
            $this->ai_agnttool_updated_timestamp = $value;
        }
    }

    /**
     * Updated User #
     *
     *
     *
     * {domain{user_id}}
     *
     * @var int|null Domain: user_id Type: bigint
     */
    public int|null $ai_agnttool_updated_user_id = null {
        get => $this->ai_agnttool_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('ai_agnttool_updated_user_id', $value);
            $this->ai_agnttool_updated_user_id = $value;
        }
    }
}
