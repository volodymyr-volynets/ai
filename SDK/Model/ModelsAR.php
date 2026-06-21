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

class ModelsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Models::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ai_model_tenant_id','ai_model_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ai_model_tenant_id = null {
        get => $this->ai_model_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ai_model_tenant_id', $value);
            $this->ai_model_tenant_id = $value;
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
    public string|null $ai_model_code = null {
        get => $this->ai_model_code;
        set {
            $this->setFullPkAndFilledColumn('ai_model_code', $value);
            $this->ai_model_code = $value;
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
    public string|null $ai_model_ai_provider_code = null {
        get => $this->ai_model_ai_provider_code;
        set {
            $this->setFullPkAndFilledColumn('ai_model_ai_provider_code', $value);
            $this->ai_model_ai_provider_code = $value;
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
    public string|null $ai_model_name = null {
        get => $this->ai_model_name;
        set {
            $this->setFullPkAndFilledColumn('ai_model_name', $value);
            $this->ai_model_name = $value;
        }
    }

    /**
     * Provider Name
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $ai_model_provider_name = null {
        get => $this->ai_model_provider_name;
        set {
            $this->setFullPkAndFilledColumn('ai_model_provider_name', $value);
            $this->ai_model_provider_name = $value;
        }
    }

    /**
     * Provider Version
     *
     *
     *
     * {domain{version_code}}
     *
     * @var string|null Domain: version_code Type: varchar
     */
    public string|null $ai_model_provider_version = null {
        get => $this->ai_model_provider_version;
        set {
            $this->setFullPkAndFilledColumn('ai_model_provider_version', $value);
            $this->ai_model_provider_version = $value;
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
    public int|null $ai_model_weight = null {
        get => $this->ai_model_weight;
        set {
            $this->setFullPkAndFilledColumn('ai_model_weight', $value);
            $this->ai_model_weight = $value;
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
    public int|null $ai_model_default = 0 {
        get => $this->ai_model_default;
        set {
            $this->setFullPkAndFilledColumn('ai_model_default', $value);
            $this->ai_model_default = $value;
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
    public int|null $ai_model_text = 0 {
        get => $this->ai_model_text;
        set {
            $this->setFullPkAndFilledColumn('ai_model_text', $value);
            $this->ai_model_text = $value;
        }
    }

    /**
     * Embedding
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $ai_model_embedding = 0 {
        get => $this->ai_model_embedding;
        set {
            $this->setFullPkAndFilledColumn('ai_model_embedding', $value);
            $this->ai_model_embedding = $value;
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
    public int|null $ai_model_image = 0 {
        get => $this->ai_model_image;
        set {
            $this->setFullPkAndFilledColumn('ai_model_image', $value);
            $this->ai_model_image = $value;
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
    public int|null $ai_model_sound = 0 {
        get => $this->ai_model_sound;
        set {
            $this->setFullPkAndFilledColumn('ai_model_sound', $value);
            $this->ai_model_sound = $value;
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
    public int|null $ai_model_transcript = 0 {
        get => $this->ai_model_transcript;
        set {
            $this->setFullPkAndFilledColumn('ai_model_transcript', $value);
            $this->ai_model_transcript = $value;
        }
    }

    /**
     * Deprecated
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $ai_model_deprecated = null {
        get => $this->ai_model_deprecated;
        set {
            $this->setFullPkAndFilledColumn('ai_model_deprecated', $value);
            $this->ai_model_deprecated = $value;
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
    public int|null $ai_model_inactive = 0 {
        get => $this->ai_model_inactive;
        set {
            $this->setFullPkAndFilledColumn('ai_model_inactive', $value);
            $this->ai_model_inactive = $value;
        }
    }
}
