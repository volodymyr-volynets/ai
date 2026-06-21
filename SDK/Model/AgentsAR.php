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

class AgentsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Agents::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ai_agent_tenant_id','ai_agent_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ai_agent_tenant_id = null {
        get => $this->ai_agent_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ai_agent_tenant_id', $value);
            $this->ai_agent_tenant_id = $value;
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
    public string|null $ai_agent_code = null {
        get => $this->ai_agent_code;
        set {
            $this->setFullPkAndFilledColumn('ai_agent_code', $value);
            $this->ai_agent_code = $value;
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
    public string|null $ai_agent_name = null {
        get => $this->ai_agent_name;
        set {
            $this->setFullPkAndFilledColumn('ai_agent_name', $value);
            $this->ai_agent_name = $value;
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
    public string|null $ai_agent_instructions = null {
        get => $this->ai_agent_instructions;
        set {
            $this->setFullPkAndFilledColumn('ai_agent_instructions', $value);
            $this->ai_agent_instructions = $value;
        }
    }

    /**
     * Output Instruction
     *
     *
     *
     * {domain{agent_instructions}}
     *
     * @var string|null Domain: agent_instructions Type: text
     */
    public string|null $ai_agent_output_instruction = null {
        get => $this->ai_agent_output_instruction;
        set {
            $this->setFullPkAndFilledColumn('ai_agent_output_instruction', $value);
            $this->ai_agent_output_instruction = $value;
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
    public string|null $ai_agent_ai_provider_code = null {
        get => $this->ai_agent_ai_provider_code;
        set {
            $this->setFullPkAndFilledColumn('ai_agent_ai_provider_code', $value);
            $this->ai_agent_ai_provider_code = $value;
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
    public string|null $ai_agent_ai_model_code = null {
        get => $this->ai_agent_ai_model_code;
        set {
            $this->setFullPkAndFilledColumn('ai_agent_ai_model_code', $value);
            $this->ai_agent_ai_model_code = $value;
        }
    }

    /**
     * U/M User Code (Assistant)
     *
     *
     *
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $ai_agent_assistant_um_user_code = null {
        get => $this->ai_agent_assistant_um_user_code;
        set {
            $this->setFullPkAndFilledColumn('ai_agent_assistant_um_user_code', $value);
            $this->ai_agent_assistant_um_user_code = $value;
        }
    }

    /**
     * Mention
     *
     *
     *
     * {domain{mention}}
     *
     * @var string|null Domain: mention Type: varchar
     */
    public string|null $ai_agent_assistant_mention = null {
        get => $this->ai_agent_assistant_mention;
        set {
            $this->setFullPkAndFilledColumn('ai_agent_assistant_mention', $value);
            $this->ai_agent_assistant_mention = $value;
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
    public int|null $ai_agent_weight = 0 {
        get => $this->ai_agent_weight;
        set {
            $this->setFullPkAndFilledColumn('ai_agent_weight', $value);
            $this->ai_agent_weight = $value;
        }
    }

    /**
     * Default
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $ai_agent_default = 0 {
        get => $this->ai_agent_default;
        set {
            $this->setFullPkAndFilledColumn('ai_agent_default', $value);
            $this->ai_agent_default = $value;
        }
    }

    /**
     * Text
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $ai_agent_text = 0 {
        get => $this->ai_agent_text;
        set {
            $this->setFullPkAndFilledColumn('ai_agent_text', $value);
            $this->ai_agent_text = $value;
        }
    }

    /**
     * Embeddings
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $ai_agent_embedding = 0 {
        get => $this->ai_agent_embedding;
        set {
            $this->setFullPkAndFilledColumn('ai_agent_embedding', $value);
            $this->ai_agent_embedding = $value;
        }
    }

    /**
     * Image
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $ai_agent_image = 0 {
        get => $this->ai_agent_image;
        set {
            $this->setFullPkAndFilledColumn('ai_agent_image', $value);
            $this->ai_agent_image = $value;
        }
    }

    /**
     * Sound
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $ai_agent_sound = 0 {
        get => $this->ai_agent_sound;
        set {
            $this->setFullPkAndFilledColumn('ai_agent_sound', $value);
            $this->ai_agent_sound = $value;
        }
    }

    /**
     * Transcript
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $ai_agent_transcript = 0 {
        get => $this->ai_agent_transcript;
        set {
            $this->setFullPkAndFilledColumn('ai_agent_transcript', $value);
            $this->ai_agent_transcript = $value;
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
    public int|null $ai_agent_inactive = 0 {
        get => $this->ai_agent_inactive;
        set {
            $this->setFullPkAndFilledColumn('ai_agent_inactive', $value);
            $this->ai_agent_inactive = $value;
        }
    }
}
