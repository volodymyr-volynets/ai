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

class ProvidersAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Providers::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ai_provider_tenant_id','ai_provider_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ai_provider_tenant_id = null {
        get => $this->ai_provider_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ai_provider_tenant_id', $value);
            $this->ai_provider_tenant_id = $value;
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
    public string|null $ai_provider_code = null {
        get => $this->ai_provider_code;
        set {
            $this->setFullPkAndFilledColumn('ai_provider_code', $value);
            $this->ai_provider_code = $value;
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
    public string|null $ai_provider_name = null {
        get => $this->ai_provider_name;
        set {
            $this->setFullPkAndFilledColumn('ai_provider_name', $value);
            $this->ai_provider_name = $value;
        }
    }

    /**
     * Icon
     *
     *
     *
     * {domain{icon}}
     *
     * @var string|null Domain: icon Type: varchar
     */
    public string|null $ai_provider_icon = null {
        get => $this->ai_provider_icon;
        set {
            $this->setFullPkAndFilledColumn('ai_provider_icon', $value);
            $this->ai_provider_icon = $value;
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
    public int|null $ai_provider_weight = null {
        get => $this->ai_provider_weight;
        set {
            $this->setFullPkAndFilledColumn('ai_provider_weight', $value);
            $this->ai_provider_weight = $value;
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
    public int|null $ai_provider_default = 0 {
        get => $this->ai_provider_default;
        set {
            $this->setFullPkAndFilledColumn('ai_provider_default', $value);
            $this->ai_provider_default = $value;
        }
    }

    /**
     * API Key
     *
     *
     *
     * {domain{encrypted_password}}
     *
     * @var string|null Domain: encrypted_password Type: bytea
     */
    public string|null $ai_provider_api_key = null {
        get => $this->ai_provider_api_key;
        set {
            $this->setFullPkAndFilledColumn('ai_provider_api_key', $value);
            $this->ai_provider_api_key = $value;
        }
    }

    /**
     * API URL
     *
     *
     *
     * {domain{url}}
     *
     * @var string|null Domain: url Type: text
     */
    public string|null $ai_provider_api_url = null {
        get => $this->ai_provider_api_url;
        set {
            $this->setFullPkAndFilledColumn('ai_provider_api_url', $value);
            $this->ai_provider_api_url = $value;
        }
    }

    /**
     * Model (API)
     *
     *
     *
     * {domain{model}}
     *
     * @var string|null Domain: model Type: varchar
     */
    public string|null $ai_provider_api_model = null {
        get => $this->ai_provider_api_model;
        set {
            $this->setFullPkAndFilledColumn('ai_provider_api_model', $value);
            $this->ai_provider_api_model = $value;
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
    public int|null $ai_provider_inactive = 0 {
        get => $this->ai_provider_inactive;
        set {
            $this->setFullPkAndFilledColumn('ai_provider_inactive', $value);
            $this->ai_provider_inactive = $value;
        }
    }
}
