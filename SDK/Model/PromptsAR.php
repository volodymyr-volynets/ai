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

class PromptsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Prompts::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ai_prompt_tenant_id','ai_prompt_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ai_prompt_tenant_id = null {
        get => $this->ai_prompt_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ai_prompt_tenant_id', $value);
            $this->ai_prompt_tenant_id = $value;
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
    public string|null $ai_prompt_code = null {
        get => $this->ai_prompt_code;
        set {
            $this->setFullPkAndFilledColumn('ai_prompt_code', $value);
            $this->ai_prompt_code = $value;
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
    public string|null $ai_prompt_name = null {
        get => $this->ai_prompt_name;
        set {
            $this->setFullPkAndFilledColumn('ai_prompt_name', $value);
            $this->ai_prompt_name = $value;
        }
    }

    /**
     * Content
     *
     *
     *
     * {domain{content}}
     *
     * @var string|null Domain: content Type: text
     */
    public string|null $ai_prompt_content = null {
        get => $this->ai_prompt_content;
        set {
            $this->setFullPkAndFilledColumn('ai_prompt_content', $value);
            $this->ai_prompt_content = $value;
        }
    }

    /**
     * Weight
     *
     *
     *
     * {domain{weight}}
     *
     * @var int|null Domain: weight Type: integer
     */
    public int|null $ai_prompt_weight = null {
        get => $this->ai_prompt_weight;
        set {
            $this->setFullPkAndFilledColumn('ai_prompt_weight', $value);
            $this->ai_prompt_weight = $value;
        }
    }

    /**
     * Module Code
     *
     *
     *
     * {domain{module_code}}
     *
     * @var string|null Domain: module_code Type: char
     */
    public string|null $ai_prompt_module_code = null {
        get => $this->ai_prompt_module_code;
        set {
            $this->setFullPkAndFilledColumn('ai_prompt_module_code', $value);
            $this->ai_prompt_module_code = $value;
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
    public int|null $ai_prompt_inactive = 0 {
        get => $this->ai_prompt_inactive;
        set {
            $this->setFullPkAndFilledColumn('ai_prompt_inactive', $value);
            $this->ai_prompt_inactive = $value;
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
    public string|null $ai_prompt_inserted_timestamp = null {
        get => $this->ai_prompt_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ai_prompt_inserted_timestamp', $value);
            $this->ai_prompt_inserted_timestamp = $value;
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
    public int|null $ai_prompt_inserted_user_id = null {
        get => $this->ai_prompt_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('ai_prompt_inserted_user_id', $value);
            $this->ai_prompt_inserted_user_id = $value;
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
    public string|null $ai_prompt_updated_timestamp = null {
        get => $this->ai_prompt_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ai_prompt_updated_timestamp', $value);
            $this->ai_prompt_updated_timestamp = $value;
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
    public int|null $ai_prompt_updated_user_id = null {
        get => $this->ai_prompt_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('ai_prompt_updated_user_id', $value);
            $this->ai_prompt_updated_user_id = $value;
        }
    }
}
