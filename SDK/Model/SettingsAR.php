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

class SettingsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Settings::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ai_setting_tenant_id','ai_setting_module_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ai_setting_tenant_id = null {
        get => $this->ai_setting_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ai_setting_tenant_id', $value);
            $this->ai_setting_tenant_id = $value;
        }
    }

    /**
     * Module #
     *
     *
     *
     * {domain{module_id}}
     *
     * @var int|null Domain: module_id Type: integer
     */
    public int|null $ai_setting_module_id = null {
        get => $this->ai_setting_module_id;
        set {
            $this->setFullPkAndFilledColumn('ai_setting_module_id', $value);
            $this->ai_setting_module_id = $value;
        }
    }

    /**
     * Default Text Agent Code
     *
     *
     *
     * {domain{code255}}
     *
     * @var string|null Domain: code255 Type: varchar
     */
    public string|null $ai_setting_default_ai_agent_code = null {
        get => $this->ai_setting_default_ai_agent_code;
        set {
            $this->setFullPkAndFilledColumn('ai_setting_default_ai_agent_code', $value);
            $this->ai_setting_default_ai_agent_code = $value;
        }
    }

    /**
     * Default Image Agent Code
     *
     *
     *
     * {domain{code255}}
     *
     * @var string|null Domain: code255 Type: varchar
     */
    public string|null $ai_setting_image_ai_agent_code = null {
        get => $this->ai_setting_image_ai_agent_code;
        set {
            $this->setFullPkAndFilledColumn('ai_setting_image_ai_agent_code', $value);
            $this->ai_setting_image_ai_agent_code = $value;
        }
    }

    /**
     * Default Sound Agent Code
     *
     *
     *
     * {domain{code255}}
     *
     * @var string|null Domain: code255 Type: varchar
     */
    public string|null $ai_setting_sound_ai_agent_code = null {
        get => $this->ai_setting_sound_ai_agent_code;
        set {
            $this->setFullPkAndFilledColumn('ai_setting_sound_ai_agent_code', $value);
            $this->ai_setting_sound_ai_agent_code = $value;
        }
    }

    /**
     * Default Transcript Agent Code
     *
     *
     *
     * {domain{code255}}
     *
     * @var string|null Domain: code255 Type: varchar
     */
    public string|null $ai_setting_transcript_ai_agent_code = null {
        get => $this->ai_setting_transcript_ai_agent_code;
        set {
            $this->setFullPkAndFilledColumn('ai_setting_transcript_ai_agent_code', $value);
            $this->ai_setting_transcript_ai_agent_code = $value;
        }
    }

    /**
     * Default Embedding Agent Code
     *
     *
     *
     * {domain{code255}}
     *
     * @var string|null Domain: code255 Type: varchar
     */
    public string|null $ai_setting_embedding_ai_agent_code = null {
        get => $this->ai_setting_embedding_ai_agent_code;
        set {
            $this->setFullPkAndFilledColumn('ai_setting_embedding_ai_agent_code', $value);
            $this->ai_setting_embedding_ai_agent_code = $value;
        }
    }

    /**
     * Catalog Code
     *
     *
     *
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $ai_setting_default_dt_catalog_code = null {
        get => $this->ai_setting_default_dt_catalog_code;
        set {
            $this->setFullPkAndFilledColumn('ai_setting_default_dt_catalog_code', $value);
            $this->ai_setting_default_dt_catalog_code = $value;
        }
    }

    /**
     * Sequence
     *
     *
     *
     *
     *
     * @var int|null Type: bigserial
     */
    public int|null $ai_setting_sequence = null {
        get => $this->ai_setting_sequence;
        set {
            $this->setFullPkAndFilledColumn('ai_setting_sequence', $value);
            $this->ai_setting_sequence = $value;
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
    public int|null $ai_setting_inactive = 0 {
        get => $this->ai_setting_inactive;
        set {
            $this->setFullPkAndFilledColumn('ai_setting_inactive', $value);
            $this->ai_setting_inactive = $value;
        }
    }

    /**
     * Optimistic Lock
     *
     *
     *
     * {domain{optimistic_lock}}
     *
     * @var string|null Domain: optimistic_lock Type: timestamp
     */
    public string|null $ai_setting_optimistic_lock = 'now()' {
        get => $this->ai_setting_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('ai_setting_optimistic_lock', $value);
            $this->ai_setting_optimistic_lock = $value;
        }
    }
}
