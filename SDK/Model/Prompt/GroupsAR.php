<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Model\Prompt;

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
    public array $object_table_pk = ['ai_promgrp_tenant_id','ai_promgrp_ai_prompt_code','ai_promgrp_ai_group_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ai_promgrp_tenant_id = null {
        get => $this->ai_promgrp_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ai_promgrp_tenant_id', $value);
            $this->ai_promgrp_tenant_id = $value;
        }
    }

    /**
     * Prompt Code
     *
     *
     *
     * {domain{code255}}
     *
     * @var string|null Domain: code255 Type: varchar
     */
    public string|null $ai_promgrp_ai_prompt_code = null {
        get => $this->ai_promgrp_ai_prompt_code;
        set {
            $this->setFullPkAndFilledColumn('ai_promgrp_ai_prompt_code', $value);
            $this->ai_promgrp_ai_prompt_code = $value;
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
    public string|null $ai_promgrp_ai_group_code = null {
        get => $this->ai_promgrp_ai_group_code;
        set {
            $this->setFullPkAndFilledColumn('ai_promgrp_ai_group_code', $value);
            $this->ai_promgrp_ai_group_code = $value;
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
    public int|null $ai_promgrp_inactive = 0 {
        get => $this->ai_promgrp_inactive;
        set {
            $this->setFullPkAndFilledColumn('ai_promgrp_inactive', $value);
            $this->ai_promgrp_inactive = $value;
        }
    }
}
