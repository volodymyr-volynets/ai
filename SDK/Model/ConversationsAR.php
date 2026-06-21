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

class ConversationsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Conversations::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ai_conversation_tenant_id','ai_conversation_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ai_conversation_tenant_id = null {
        get => $this->ai_conversation_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ai_conversation_tenant_id', $value);
            $this->ai_conversation_tenant_id = $value;
        }
    }

    /**
     * Code
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $ai_conversation_code = null {
        get => $this->ai_conversation_code;
        set {
            $this->setFullPkAndFilledColumn('ai_conversation_code', $value);
            $this->ai_conversation_code = $value;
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
    public string|null $ai_conversation_name = null {
        get => $this->ai_conversation_name;
        set {
            $this->setFullPkAndFilledColumn('ai_conversation_name', $value);
            $this->ai_conversation_name = $value;
        }
    }

    /**
     * Prompt Instructions
     *
     *
     *
     * {domain{agent_instructions}}
     *
     * @var string|null Domain: agent_instructions Type: text
     */
    public string|null $ai_conversation_instructions = null {
        get => $this->ai_conversation_instructions;
        set {
            $this->setFullPkAndFilledColumn('ai_conversation_instructions', $value);
            $this->ai_conversation_instructions = $value;
        }
    }

    /**
     * Provider Code
     *
     *
     *
     * {domain{code255}}
     *
     * @var string|null Domain: code255 Type: varchar
     */
    public string|null $ai_conversation_ai_provider_code = null {
        get => $this->ai_conversation_ai_provider_code;
        set {
            $this->setFullPkAndFilledColumn('ai_conversation_ai_provider_code', $value);
            $this->ai_conversation_ai_provider_code = $value;
        }
    }

    /**
     * Model Code
     *
     *
     *
     * {domain{code255}}
     *
     * @var string|null Domain: code255 Type: varchar
     */
    public string|null $ai_conversation_ai_model_code = null {
        get => $this->ai_conversation_ai_model_code;
        set {
            $this->setFullPkAndFilledColumn('ai_conversation_ai_model_code', $value);
            $this->ai_conversation_ai_model_code = $value;
        }
    }

    /**
     * Role Code
     *
     *
     *
     * {domain{lgroup_code}}
     *
     * @var string|null Domain: lgroup_code Type: varchar
     */
    public string|null $ai_conversation_role_code = null {
        get => $this->ai_conversation_role_code;
        set {
            $this->setFullPkAndFilledColumn('ai_conversation_role_code', $value);
            $this->ai_conversation_role_code = $value;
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
    public string|null $ai_conversation_ai_agent_code = null {
        get => $this->ai_conversation_ai_agent_code;
        set {
            $this->setFullPkAndFilledColumn('ai_conversation_ai_agent_code', $value);
            $this->ai_conversation_ai_agent_code = $value;
        }
    }

    /**
     * Provider Response #
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $ai_conversation_provider_response_id = null {
        get => $this->ai_conversation_provider_response_id;
        set {
            $this->setFullPkAndFilledColumn('ai_conversation_provider_response_id', $value);
            $this->ai_conversation_provider_response_id = $value;
        }
    }

    /**
     * Total Token Counter
     *
     *
     *
     * {domain{bigcounter}}
     *
     * @var int|null Domain: bigcounter Type: bigint
     */
    public int|null $ai_conversation_total_token_counter = 0 {
        get => $this->ai_conversation_total_token_counter;
        set {
            $this->setFullPkAndFilledColumn('ai_conversation_total_token_counter', $value);
            $this->ai_conversation_total_token_counter = $value;
        }
    }

    /**
     * U/M User #
     *
     *
     *
     * {domain{user_id}}
     *
     * @var int|null Domain: user_id Type: bigint
     */
    public int|null $ai_conversation_um_user_id = null {
        get => $this->ai_conversation_um_user_id;
        set {
            $this->setFullPkAndFilledColumn('ai_conversation_um_user_id', $value);
            $this->ai_conversation_um_user_id = $value;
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
    public int|null $ai_conversation_inactive = 0 {
        get => $this->ai_conversation_inactive;
        set {
            $this->setFullPkAndFilledColumn('ai_conversation_inactive', $value);
            $this->ai_conversation_inactive = $value;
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
    public string|null $ai_conversation_inserted_timestamp = null {
        get => $this->ai_conversation_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ai_conversation_inserted_timestamp', $value);
            $this->ai_conversation_inserted_timestamp = $value;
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
    public int|null $ai_conversation_inserted_user_id = null {
        get => $this->ai_conversation_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('ai_conversation_inserted_user_id', $value);
            $this->ai_conversation_inserted_user_id = $value;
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
    public string|null $ai_conversation_updated_timestamp = null {
        get => $this->ai_conversation_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ai_conversation_updated_timestamp', $value);
            $this->ai_conversation_updated_timestamp = $value;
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
    public int|null $ai_conversation_updated_user_id = null {
        get => $this->ai_conversation_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('ai_conversation_updated_user_id', $value);
            $this->ai_conversation_updated_user_id = $value;
        }
    }
}
