<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Model\Conversation;

use Object\ActiveRecord;

class MessagesAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Messages::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ai_convmessage_tenant_id','ai_convmessage_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ai_convmessage_tenant_id = null {
        get => $this->ai_convmessage_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_tenant_id', $value);
            $this->ai_convmessage_tenant_id = $value;
        }
    }

    /**
     * Message Code
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $ai_convmessage_code = null {
        get => $this->ai_convmessage_code;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_code', $value);
            $this->ai_convmessage_code = $value;
        }
    }

    /**
     * Conversation Code
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $ai_convmessage_ai_conversation_code = null {
        get => $this->ai_convmessage_ai_conversation_code;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_ai_conversation_code', $value);
            $this->ai_convmessage_ai_conversation_code = $value;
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
    public int|null $ai_convmessage_um_user_id = null {
        get => $this->ai_convmessage_um_user_id;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_um_user_id', $value);
            $this->ai_convmessage_um_user_id = $value;
        }
    }

    /**
     * U/M User Name
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $ai_convmessage_um_user_name = null {
        get => $this->ai_convmessage_um_user_name;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_um_user_name', $value);
            $this->ai_convmessage_um_user_name = $value;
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
    public string|null $ai_convmessage_ai_provider_code = null {
        get => $this->ai_convmessage_ai_provider_code;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_ai_provider_code', $value);
            $this->ai_convmessage_ai_provider_code = $value;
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
    public string|null $ai_convmessage_ai_model_code = null {
        get => $this->ai_convmessage_ai_model_code;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_ai_model_code', $value);
            $this->ai_convmessage_ai_model_code = $value;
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
    public string|null $ai_convmessage_role_code = null {
        get => $this->ai_convmessage_role_code;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_role_code', $value);
            $this->ai_convmessage_role_code = $value;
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
    public string|null $ai_convmessage_ai_agent_code = null {
        get => $this->ai_convmessage_ai_agent_code;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_ai_agent_code', $value);
            $this->ai_convmessage_ai_agent_code = $value;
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
    public string|null $ai_convmessage_content = null {
        get => $this->ai_convmessage_content;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_content', $value);
            $this->ai_convmessage_content = $value;
        }
    }

    /**
     * Usage (JSON)
     *
     *
     *
     * {domain{usage_json}}
     *
     * @var mixed Domain: usage_json Type: json
     */
    public mixed $ai_convmessage_usage_json = null {
        get => $this->ai_convmessage_usage_json;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_usage_json', $value);
            $this->ai_convmessage_usage_json = $value;
        }
    }

    /**
     * Meta (JSON)
     *
     *
     *
     * {domain{metadata_json}}
     *
     * @var mixed Domain: metadata_json Type: json
     */
    public mixed $ai_convmessage_metadata_json = null {
        get => $this->ai_convmessage_metadata_json;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_metadata_json', $value);
            $this->ai_convmessage_metadata_json = $value;
        }
    }

    /**
     * Is File
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $ai_convmessage_is_file = 0 {
        get => $this->ai_convmessage_is_file;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_is_file', $value);
            $this->ai_convmessage_is_file = $value;
        }
    }

    /**
     * Is Image
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $ai_convmessage_is_image = 0 {
        get => $this->ai_convmessage_is_image;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_is_image', $value);
            $this->ai_convmessage_is_image = $value;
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
    public string|null $ai_convmessage_ai_tool_tool_name = null {
        get => $this->ai_convmessage_ai_tool_tool_name;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_ai_tool_tool_name', $value);
            $this->ai_convmessage_ai_tool_tool_name = $value;
        }
    }

    /**
     * Tool Calls (JSON)
     *
     *
     *
     * {domain{tool_calls_json}}
     *
     * @var mixed Domain: tool_calls_json Type: json
     */
    public mixed $ai_convmessage_tool_calls_json = null {
        get => $this->ai_convmessage_tool_calls_json;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_tool_calls_json', $value);
            $this->ai_convmessage_tool_calls_json = $value;
        }
    }

    /**
     * Tool Results (JSON)
     *
     *
     *
     * {domain{tool_calls_json}}
     *
     * @var mixed Domain: tool_calls_json Type: json
     */
    public mixed $ai_convmessage_tool_results_json = null {
        get => $this->ai_convmessage_tool_results_json;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_tool_results_json', $value);
            $this->ai_convmessage_tool_results_json = $value;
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
    public string|null $ai_convmessage_provider_response_id = null {
        get => $this->ai_convmessage_provider_response_id;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_provider_response_id', $value);
            $this->ai_convmessage_provider_response_id = $value;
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
    public int|null $ai_convmessage_inactive = 0 {
        get => $this->ai_convmessage_inactive;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_inactive', $value);
            $this->ai_convmessage_inactive = $value;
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
    public string|null $ai_convmessage_inserted_timestamp = null {
        get => $this->ai_convmessage_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_inserted_timestamp', $value);
            $this->ai_convmessage_inserted_timestamp = $value;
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
    public int|null $ai_convmessage_inserted_user_id = null {
        get => $this->ai_convmessage_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_inserted_user_id', $value);
            $this->ai_convmessage_inserted_user_id = $value;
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
    public string|null $ai_convmessage_updated_timestamp = null {
        get => $this->ai_convmessage_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_updated_timestamp', $value);
            $this->ai_convmessage_updated_timestamp = $value;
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
    public int|null $ai_convmessage_updated_user_id = null {
        get => $this->ai_convmessage_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('ai_convmessage_updated_user_id', $value);
            $this->ai_convmessage_updated_user_id = $value;
        }
    }
}
