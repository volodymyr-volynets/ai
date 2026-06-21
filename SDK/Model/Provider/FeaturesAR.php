<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Model\Provider;

use Object\ActiveRecord;

class FeaturesAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Features::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ai_provfeatu_tenant_id','ai_provfeatu_ai_provider_code','ai_provfeatu_ai_feature_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ai_provfeatu_tenant_id = null {
        get => $this->ai_provfeatu_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ai_provfeatu_tenant_id', $value);
            $this->ai_provfeatu_tenant_id = $value;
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
    public string|null $ai_provfeatu_ai_provider_code = null {
        get => $this->ai_provfeatu_ai_provider_code;
        set {
            $this->setFullPkAndFilledColumn('ai_provfeatu_ai_provider_code', $value);
            $this->ai_provfeatu_ai_provider_code = $value;
        }
    }

    /**
     * Feature Code
     *
     *
     *
     * {domain{code255}}
     *
     * @var string|null Domain: code255 Type: varchar
     */
    public string|null $ai_provfeatu_ai_feature_code = null {
        get => $this->ai_provfeatu_ai_feature_code;
        set {
            $this->setFullPkAndFilledColumn('ai_provfeatu_ai_feature_code', $value);
            $this->ai_provfeatu_ai_feature_code = $value;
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
    public int|null $ai_provfeatu_inactive = 0 {
        get => $this->ai_provfeatu_inactive;
        set {
            $this->setFullPkAndFilledColumn('ai_provfeatu_inactive', $value);
            $this->ai_provfeatu_inactive = $value;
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
    public string|null $ai_provfeatu_inserted_timestamp = null {
        get => $this->ai_provfeatu_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ai_provfeatu_inserted_timestamp', $value);
            $this->ai_provfeatu_inserted_timestamp = $value;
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
    public int|null $ai_provfeatu_inserted_user_id = null {
        get => $this->ai_provfeatu_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('ai_provfeatu_inserted_user_id', $value);
            $this->ai_provfeatu_inserted_user_id = $value;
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
    public string|null $ai_provfeatu_updated_timestamp = null {
        get => $this->ai_provfeatu_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ai_provfeatu_updated_timestamp', $value);
            $this->ai_provfeatu_updated_timestamp = $value;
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
    public int|null $ai_provfeatu_updated_user_id = null {
        get => $this->ai_provfeatu_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('ai_provfeatu_updated_user_id', $value);
            $this->ai_provfeatu_updated_user_id = $value;
        }
    }
}
