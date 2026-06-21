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

class GroupsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Groups::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ai_agntgrp_tenant_id','ai_agntgrp_ai_agent_code','ai_agntgrp_ai_group_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ai_agntgrp_tenant_id = null {
        get => $this->ai_agntgrp_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ai_agntgrp_tenant_id', $value);
            $this->ai_agntgrp_tenant_id = $value;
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
    public string|null $ai_agntgrp_ai_agent_code = null {
        get => $this->ai_agntgrp_ai_agent_code;
        set {
            $this->setFullPkAndFilledColumn('ai_agntgrp_ai_agent_code', $value);
            $this->ai_agntgrp_ai_agent_code = $value;
        }
    }

    /**
     * Group Code
     *
     *
     *
     * {domain{code255}}
     *
     * @var string|null Domain: code255 Type: varchar
     */
    public string|null $ai_agntgrp_ai_group_code = null {
        get => $this->ai_agntgrp_ai_group_code;
        set {
            $this->setFullPkAndFilledColumn('ai_agntgrp_ai_group_code', $value);
            $this->ai_agntgrp_ai_group_code = $value;
        }
    }

    /**
     * Import Tools
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $ai_agntgrp_import_tools = 0 {
        get => $this->ai_agntgrp_import_tools;
        set {
            $this->setFullPkAndFilledColumn('ai_agntgrp_import_tools', $value);
            $this->ai_agntgrp_import_tools = $value;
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
    public int|null $ai_agntgrp_inactive = 0 {
        get => $this->ai_agntgrp_inactive;
        set {
            $this->setFullPkAndFilledColumn('ai_agntgrp_inactive', $value);
            $this->ai_agntgrp_inactive = $value;
        }
    }
}
